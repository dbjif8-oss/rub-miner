    </div> <!-- End of main container -->

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Простая платформа для майнинга RUB с возможностью удвоения средств.</p>
                </div>
                <div class="col-md-6">
                    <h5>Быстрые ссылки</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Главная</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="logout.php" class="text-white">Выход</a></li>
                        <?php else: ?>
                        <li><a href="login.php" class="text-white">Вход</a></li>
                        <li><a href="register.php" class="text-white">Регистрация</a></li>
                        <?php endif; ?>
                        <li><a href="admin_login.php" class="text-white">Панель администратора</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS, jQuery, and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Add any custom scripts here
    </script>
</body>
</html>
