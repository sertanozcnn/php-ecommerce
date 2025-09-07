<?php declare(strict_types=1); ?>

            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                    </ul>
                </form>
                <ul class="navbar-nav navbar-right justify-content-end rightsidetop">
                    <li class="nav-link">
                        <a href="" target="_blank" class="btn btn-warning">Front End</a>
                    </li>
                    <li class="nav-link">
                        <a href="#" target="_blank" class="btn btn-warning" style="pointer-events: none">Logged in as : <?php echo $_SESSION['admin']['full_name'] ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <select onchange="location.href='?lang='+this.value" class="form-control form-control-sm" style="width:auto; display:inline-block; margin-right:10px;">
                            <option value="tr" <?= $lang=='tr'?'selected':'' ?>>TR</option>
                            <option value="en" <?= $lang=='en'?'selected':'' ?>>EN</option>
                            <option value="fr" <?= $lang=='fr'?'selected':'' ?>>FR</option>
                        </select>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
<img alt="image" src="<?= BASE_URL ?>dist-admin/images/<?php echo $_SESSION['admin']['photo'] ?: 'default.png'; ?>" class="rounded-circle-custom" id="navbarProfileImage">

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo ADMIN_URL ?>profile.php"><i class="far fa-user"></i> Edit Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo ADMIN_URL ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>