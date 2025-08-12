document.addEventListener('DOMContentLoaded', function() {
    // Переменные
    const header = document.querySelector('.header');
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav');
    const navLinks = document.querySelectorAll('.nav ul li a');
    const testimonialSlides = document.querySelectorAll('.testimonial');
    
    // Изменение стиля шапки при прокрутке
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Мобильное меню
    menuToggle.addEventListener('click', function() {
        nav.classList.toggle('active');
        menuToggle.classList.toggle('active');
        
        // Изменение иконки меню
        if (menuToggle.classList.contains('active')) {
            menuToggle.innerHTML = '<i class="fas fa-times"></i>';
        } else {
            menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
        }
    });
    
    // Закрытие мобильного меню при клике на ссылку
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            nav.classList.remove('active');
            menuToggle.classList.remove('active');
            menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
        });
    });
    
    // Плавная прокрутка к секциям
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                const headerHeight = header.offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Обновляем активную ссылку
                navLinks.forEach(link => link.classList.remove('active'));
                // Проверяем, является ли это ссылкой из навигации
                const navLink = document.querySelector(`.nav a[href="${targetId}"]`);
                if (navLink) {
                    navLink.classList.add('active');
                }
            }
        });
    });
    
    // Отслеживание активной секции при прокрутке
    function setActiveNavLink() {
        const sections = document.querySelectorAll('section[id]');
        const scrollPosition = window.scrollY + header.offsetHeight + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }
    
    window.addEventListener('scroll', setActiveNavLink);
    setActiveNavLink(); // Вызываем при загрузке страницы
    
    // Слайдер отзывов
    const testimonials = document.querySelectorAll('.testimonial');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.querySelector('.slider-nav.prev');
    const nextBtn = document.querySelector('.slider-nav.next');
    let currentSlide = 0;
    const totalSlides = testimonials.length;
    let slideInterval;
    
    // Функция для показа определенного слайда
    function showSlide(index) {
        // Скрываем текущий активный слайд
        testimonials.forEach(slide => {
            slide.classList.remove('active');
        });
        
        // Убираем активный класс у всех точек
        dots.forEach(dot => {
            dot.classList.remove('active');
        });
        
        // Показываем выбранный слайд и активируем соответствующую точку
        testimonials[index].classList.add('active');
        dots[index].classList.add('active');
        
        // Обновляем индекс текущего слайда
        currentSlide = index;
    }
    
    // Функция для показа следующего слайда
    function nextSlide() {
        const newIndex = (currentSlide + 1) % totalSlides;
        showSlide(newIndex);
    }
    
    // Функция для показа предыдущего слайда
    function prevSlide() {
        const newIndex = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(newIndex);
    }
    
    // Добавляем обработчики событий для кнопок и точек
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetInterval();
        });
        
        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetInterval();
        });
    }
    
    // Добавляем обработчики событий для точек
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            resetInterval();
        });
    });
    
    // Функция для сброса интервала автоматического переключения
    function resetInterval() {
        clearInterval(slideInterval);
        startSlideInterval();
    }
    
    // Функция для запуска автоматического переключения слайдов
    function startSlideInterval() {
        slideInterval = setInterval(nextSlide, 5000);
    }
    
    // Запускаем автоматическое переключение слайдов
    if (testimonials.length > 1) {
        startSlideInterval();
    }
    
    // Анимация появления элементов при прокрутке
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.service-card, .portfolio-item, .testimonial, .tech-icon');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementPosition < windowHeight - 100) {
                element.classList.add('animate');
            }
        });
    };
    
    // Запуск анимации при загрузке и прокрутке
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Запуск при загрузке страницы
    
    // Валидация формы
    const contactForm = document.querySelector('.contact-form form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Получение значений полей
            const name = contactForm.querySelector('input[type="text"]').value;
            const email = contactForm.querySelector('input[type="email"]').value;
            const message = contactForm.querySelector('textarea').value;
            
            // Простая валидация
            if (name.trim() === '' || email.trim() === '' || message.trim() === '') {
                alert('Пожалуйста, заполните все обязательные поля.');
                return;
            }
            
            // Здесь можно добавить код для отправки формы на сервер
            // Например, с использованием fetch API
            
            // Временное сообщение об успешной отправке
            alert('Спасибо! Ваше сообщение успешно отправлено.');
            contactForm.reset();
        });
    }
});
