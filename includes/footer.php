        </div>
    </main>
    
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5>П42</h5>
                    <p class="small">
                        Профессиональный ремонт и обслуживание автомобилей с 2010 года.
                    </p>
                    <p class="small" style="color: rgba(255,255,255,0.2);">
                        &copy; 2026 Все права защищены
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Контакты</h5>
                    <p class="mb-1">
                        <a href="tel:+79991234567">+7 (999) 123-45-67</a>
                    </p>
                    <p class="mb-1">
                        <a href="mailto:info@p42-auto.ru">info@p42-auto.ru</a>
                    </p>
                    <p style="color: rgba(255,255,255,0.4);">
                        г. Архангельск, ул. Полярная, 42 к1
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5>Режим работы</h5>
                    <p style="color: rgba(255,255,255,0.4);">
                        Пн—Пт: 9:00 – 21:00
                    </p>
                    <p style="color: rgba(255,255,255,0.4);">
                        Сб: 10:00 – 18:00
                    </p>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="text-center">
                <small class="copyright">
                    Авто-сервис &laquo;П42&raquo; — качество, проверенное временем
                </small>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Эффект скролла для навбара
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Фикс для бургер-меню — чтобы оно не чернело при нажатии
        document.addEventListener('DOMContentLoaded', function() {
            const burgerBtn = document.getElementById('burgerBtn');
            
            if (burgerBtn) {
                burgerBtn.addEventListener('click', function() {
                    setTimeout(function() {
                        burgerBtn.style.background = '#FFD700';
                        burgerBtn.style.borderColor = '#0A0A0A';
                    }, 10);
                });
                
                burgerBtn.addEventListener('blur', function() {
                    burgerBtn.style.background = '#FFD700';
                    burgerBtn.style.borderColor = '#0A0A0A';
                });
            }
        });
    </script>
</body>
</html>