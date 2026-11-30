<?php include('include/header.php'); ?>

<div class="card">

    <div class="card-body">

        <form action="" method="POST">

            <!-- Student Name -->

            <div class="form-group row">

                <label for="name"
                    class="col-sm-4 col-form-label text-right">

                    اسم الطالب

                </label>

                <div class="col-sm-5">

                    <input type="text"
                        class="form-control"
                        name="name"
                        id="name"
                        placeholder="اسم الطالب">

                </div>

            </div>

            <!-- Email -->

            <div class="form-group row">

                <label for="email"
                    class="col-sm-4 col-form-label text-right">

                    الإيميل

                </label>

                <div class="col-sm-5">

                    <input type="email"
                        class="form-control"
                        name="email"
                        id="email"
                        placeholder="الإيميل">

                </div>

            </div>

            <!-- Age -->

            <div class="form-group row">

                <label for="age"
                    class="col-sm-4 col-form-label text-right">

                    العمر

                </label>

                <div class="col-sm-5">

                    <input type="number"
                        class="form-control"
                        name="age"
                        id="age"
                        placeholder="العمر">

                </div>

            </div>

            <!-- Address -->

            <div class="form-group row">

                <label for="address"
                    class="col-sm-4 col-form-label text-right">

                    العنوان

                </label>

                <div class="col-sm-5">

                    <input type="text"
                        class="form-control"
                        name="address"
                        id="address"
                        placeholder="العنوان">

                </div>

            </div>

            <!-- Phone -->

            <div class="form-group row">

                <label for="phone"
                    class="col-sm-4 col-form-label text-right">

                    الهاتف

                </label>

                <div class="col-sm-5">

                    <input type="tel"
                        class="form-control"
                        name="phone"
                        id="phone"
                        placeholder="الهاتف">

                </div>

            </div>

            <!-- Department -->

            <div class="form-group row">

                <label for="depnum"
                    class="col-sm-4 col-form-label text-right">

                    القسم

                </label>

                <div class="col-sm-5">

                    <select class="form-control"
                        name="depnum"
                        id="depnum">

                        <option value="">
                            اختر القسم
                        </option>

                        <option value="1">
                            تطبيقات الويب
                        </option>

                        <option value="2">
                            التصميم الجرافيكي
                        </option>

                        <option value="3">
                            تطبيقات الموبايل
                        </option>

                    </select>

                </div>

            </div>

            <!-- Submit Button -->

            <div class="form-group row">

                <div class="col-sm-5 offset-sm-4">

                    <button type="submit"
                        name="submit"
                        class="btn btn-primary">

                        إضافة طالب

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<?php include('include/footer.php'); ?>