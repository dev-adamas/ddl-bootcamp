<div class="container">
    <div class="row">
        <div class="col-11 m-auto col-lg-6 mb-3">
            <h3 class="text-center">
                Personal Account Details
            </h3>
            <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">
                    <span class="lead fw-normal">Full Name:</span><span><?= $user_detail['fullname'] ?? ''; ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="lead fw-normal">Personal Email</span><span>
                    <?= $user_detail['email'] ?? ''; ?>
                </span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="lead fw-normal">Status</span><span>
                    <?= $user_detail['isVerified'] ?? 'Unverified'; ?>
                </span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="lead fw-normal">Last login</span><span>
                    <?= date("i:s", time()); ?>
                </span></li>
            </ul>
        </div>
        <div class="col-11 m-auto col-lg-6 mb-3">
            <div class="text-center">
                <h4 class="fw-bold fs-1">
                    Update Account
                </h4>
                <form action="" method="post" class="card">
                    <div class="p-3">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="@Fullname" name="">
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="eg: john@company.com" name="">
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="********" name="">
                        </div>
                        <div class="mb-3">
                           <input type="submit" class="form-control btn btn-primary" value="Update"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>