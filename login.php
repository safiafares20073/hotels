<?php
require_once('header.php');
?>
    <!-- Sign In Form Section -->
    <section class="container mt-5">
        <h2 class="text-center mb-4">Sign In</h2>
        <form id="sign-in-form" class="w-50 mx-auto">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </form>
    </section>
    <?php
require_once('footer.php');
?>
