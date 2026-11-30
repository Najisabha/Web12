<?php include('include/header.php'); ?>

<div class="card">

    <div class="card-header text-center">

        <h4>تسجيل الدخول للوحة التحكم</h4>

    </div>

    <div class="card-body">

        <form action=""
            method="POST"
            class="form-horizontal"
            id="login"
            style="min-height:250px">

            <!-- Username -->

            <div class="form-group row">

                <label for="user"
                    class="col-sm-4 col-form-label text-right">

                    اسم المستخدم

                </label>

                <div class="col-sm-4">

                    <input type="text"
                        class="form-control"
                        id="user"
                        name="username"
                        placeholder="اسم المستخدم">

                </div>

            </div>

            <!-- Password -->

            <div class="form-group row">

                <label for="pass"
                    class="col-sm-4 col-form-label text-right">

                    كلمة المرور

                </label>

                <div class="col-sm-4">

                    <input type="password"
                        class="form-control"
                        name="password"
                        id="pass"
                        placeholder="كلمة المرور">

                </div>

            </div>

            <!-- Submit Button -->

            <div class="form-group row">

                <div class="col-sm-4 offset-sm-4">

                    <button type="submit"
                        name="submit"
                        class="btn btn-primary">

                        تسجيل الدخول

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<?php include('include/footer.php'); ?>