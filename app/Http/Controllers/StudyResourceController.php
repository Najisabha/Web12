<?php

namespace App\Http\Controllers;

use App\Learning\Curriculum;
use App\Models\StudyResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudyResourceController extends Controller
{
    public function index(Request $request, Curriculum $curriculum): View
    {
        $units = $curriculum->definitions(true);
        $unit = $request->query('unit');
        $unit = is_string($unit) && $units->has($unit) ? $unit : '';
        $resources = $request->user()?->role === \App\Models\User::STUDENT
            ? StudyResource::query()->where('published', true)->whereIn('unit', $units->keys())
                ->when($unit !== '', fn ($query) => $query->where('unit', $unit))
                ->latest('id')->paginate(12)->appends($unit === '' ? [] : ['unit' => $unit])
            : null;

        return view('learning.subjects', compact('units', 'unit', 'resources'));
    }

    public function download(StudyResource $resource, Curriculum $curriculum): BinaryFileResponse
    {
        $this->ensureAvailable($resource, $curriculum);

        return response()->download(Storage::disk('local')->path($resource->path), $resource->original_name);
    }

    public function preview(StudyResource $resource, Curriculum $curriculum): BinaryFileResponse
    {
        $this->ensureAvailable($resource, $curriculum);
        abort_unless(preg_match('#^(image/(png|jpeg|webp)|audio/(mpeg|wav|x-wav)|video/mp4)$#', $resource->mime_type), 404);

        return response()->file(Storage::disk('local')->path($resource->path), [
            'Content-Type' => $resource->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function adminIndex(Curriculum $curriculum): View
    {
        return view('admin.resources.index', [
            'units' => $curriculum->definitions(),
            'resources' => StudyResource::query()->latest('id')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unit' => ['required', 'string', 'exists:course_units,slug'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'published' => ['required', 'boolean'],
            'file' => ['required', 'file', 'max:51200', 'mimes:pdf,png,jpg,jpeg,webp,mp4,mp3,wav,zip,doc,docx,ppt,pptx,xls,xlsx,txt'],
        ]);
        $file = $request->file('file');
        $path = $file->store('study-resources', 'local');
        abort_if($path === false, 507);
        try {
            $resource = new StudyResource(collect($data)->only(['unit', 'title', 'description', 'published'])->all());
            $resource->path = $path;
            $resource->original_name = basename($file->getClientOriginalName());
            $resource->mime_type = $file->getMimeType() ?: 'application/octet-stream';
            $resource->size = $file->getSize();
            $resource->save();
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return to_route('admin.resources.index')->with('status', 'تمت إضافة المورد الدراسي.');
    }

    public function update(Request $request, StudyResource $resource): RedirectResponse
    {
        $data = $request->validate([
            'unit' => ['required', 'string', 'exists:course_units,slug'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'published' => ['required', 'boolean'],
        ]);
        $resource->update($data);

        return to_route('admin.resources.index')->with('status', 'تم تحديث المورد الدراسي.');
    }

    public function destroy(Request $request, StudyResource $resource): RedirectResponse
    {
        $request->validate(['confirmed' => ['accepted']]);
        $path = $resource->path;
        $resource->delete();
        Storage::disk('local')->delete($path);

        return to_route('admin.resources.index')->with('status', 'تم حذف المورد الدراسي.');
    }

    private function ensureAvailable(StudyResource $resource, Curriculum $curriculum): void
    {
        abort_unless($resource->published && $curriculum->definitions(true)->has($resource->unit), 404);
        abort_unless(Storage::disk('local')->exists($resource->path), 404);
    }
}
