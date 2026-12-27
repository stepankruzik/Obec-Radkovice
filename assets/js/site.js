(function () {
    var menuButton = document.querySelector('[data-mobile-menu-toggle]');
    var menu = document.querySelector('[data-mobile-menu]');
    var closeButton = document.querySelector('[data-mobile-menu-close]');
    var lightbox = document.querySelector('[data-lightbox]');
    var houseModal = document.querySelector('[data-house-modal]');

    function setMenuState(isOpen) {
        if (!menuButton || !menu) {
            return;
        }

        document.body.classList.toggle('mobile-nav-open', isOpen);
        menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    }

    if (menuButton && menu) {
        menuButton.addEventListener('click', function () {
            setMenuState(!document.body.classList.contains('mobile-nav-open'));
        });

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                setMenuState(false);
            });
        }

        menu.addEventListener('click', function (event) {
            if (event.target === menu) {
                setMenuState(false);
            }
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenuState(false);
            });
        });
    }

    if (lightbox) {
        var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-item]'));
        var image = lightbox.querySelector('[data-lightbox-image]');
        var prevButton = lightbox.querySelector('[data-lightbox-prev]');
        var nextButton = lightbox.querySelector('[data-lightbox-next]');
        var closeButtons = lightbox.querySelectorAll('[data-lightbox-close]');
        var currentIndex = 0;

        function renderLightbox(index) {
            var item = items[index];
            if (!item || !image) {
                return;
            }

            currentIndex = index;
            image.src = item.getAttribute('data-lightbox-src') || item.getAttribute('href') || '';
            image.alt = item.querySelector('img') ? item.querySelector('img').alt : '';
        }

        function openLightbox(index) {
            renderLightbox(index);
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('lightbox-open');
        }

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('lightbox-open');
        }

        function showNext(step) {
            if (!items.length) {
                return;
            }

            currentIndex = (currentIndex + step + items.length) % items.length;
            renderLightbox(currentIndex);
        }

        items.forEach(function (item, index) {
            item.addEventListener('click', function (event) {
                event.preventDefault();
                openLightbox(index);
            });
        });

        if (prevButton) {
            prevButton.addEventListener('click', function () {
                showNext(-1);
            });
        }

        if (nextButton) {
            nextButton.addEventListener('click', function () {
                showNext(1);
            });
        }

        closeButtons.forEach(function (button) {
            button.addEventListener('click', closeLightbox);
        });
    }

    var carousel = document.querySelector('[data-carousel]');
    if (carousel) {
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('[data-carousel-slide]'));
        var dots = Array.prototype.slice.call(carousel.querySelectorAll('[data-carousel-dot]'));
        var prev = carousel.querySelector('[data-carousel-prev]');
        var next = carousel.querySelector('[data-carousel-next]');
        var searchInputs = Array.prototype.slice.call(carousel.querySelectorAll('.search-panel input[type="search"]'));
        var currentSlide = 0;
        var timer = null;
        var isPaused = false;

        function renderSlide(index) {
            if (!slides.length) {
                return;
            }

            currentSlide = (index + slides.length) % slides.length;

            slides.forEach(function (slide, slideIndex) {
                slide.classList.toggle('is-active', slideIndex === currentSlide);
            });

            dots.forEach(function (dot, dotIndex) {
                dot.classList.toggle('is-active', dotIndex === currentSlide);
            });
        }

        function restartTimer() {
            if (timer) {
                window.clearInterval(timer);
            }

            if (slides.length > 1 && !isPaused) {
                timer = window.setInterval(function () {
                    renderSlide(currentSlide + 1);
                }, 6000);
            }
        }

        function setPausedState(shouldPause) {
            isPaused = shouldPause;
            restartTimer();
        }

        if (prev) {
            prev.addEventListener('click', function () {
                renderSlide(currentSlide - 1);
                restartTimer();
            });
        }

        if (next) {
            next.addEventListener('click', function () {
                renderSlide(currentSlide + 1);
                restartTimer();
            });
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                renderSlide(parseInt(dot.getAttribute('data-carousel-index') || '0', 10));
                restartTimer();
            });
        });

        searchInputs.forEach(function (input) {
            input.addEventListener('focus', function () {
                setPausedState(true);
            });

            input.addEventListener('blur', function () {
                setPausedState(false);
            });

            input.addEventListener('input', function () {
                var value = input.value;
                searchInputs.forEach(function (otherInput) {
                    if (otherInput !== input) {
                        otherInput.value = value;
                    }
                });
            });
        });

        renderSlide(0);
        restartTimer();
    }

    if (houseModal) {
        var houseCards = Array.prototype.slice.call(document.querySelectorAll('[data-house-card]'));
        var houseImage = houseModal.querySelector('[data-house-image]');
        var housePeriod = houseModal.querySelector('[data-house-period]');
        var houseTitle = houseModal.querySelector('[data-house-title]');
        var houseSummary = houseModal.querySelector('[data-house-summary]');
        var houseDetails = houseModal.querySelector('[data-house-details]');
        var housePrev = houseModal.querySelector('[data-house-prev]');
        var houseNext = houseModal.querySelector('[data-house-next]');
        var houseCloses = houseModal.querySelectorAll('[data-house-close]');
        var currentHouseIndex = 0;

        function renderHouse(index) {
            var card = houseCards[index];
            var details = [];

            if (!card) {
                return;
            }

            currentHouseIndex = index;

            try {
                details = JSON.parse(card.getAttribute('data-house-details') || '[]');
            } catch (error) {
                details = [];
            }

            if (houseImage) {
                houseImage.style.backgroundImage = 'url("' + (card.getAttribute('data-house-image') || '') + '")';
            }

            if (housePeriod) {
                housePeriod.textContent = card.getAttribute('data-house-period') || '';
            }

            if (houseTitle) {
                houseTitle.textContent = card.getAttribute('data-house-title') || '';
            }

            if (houseSummary) {
                houseSummary.textContent = card.getAttribute('data-house-summary') || '';
            }

            if (houseDetails) {
                houseDetails.innerHTML = '';
                details.forEach(function (detail) {
                    var item = document.createElement('div');
                    item.className = 'history-modal-detail';
                    item.textContent = detail;
                    houseDetails.appendChild(item);
                });
            }
        }

        function openHouseModal(index) {
            renderHouse(index);
            houseModal.classList.add('is-open');
            houseModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('lightbox-open');
        }

        function closeHouseModal() {
            houseModal.classList.remove('is-open');
            houseModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('lightbox-open');
        }

        function stepHouse(step) {
            if (!houseCards.length) {
                return;
            }

            currentHouseIndex = (currentHouseIndex + step + houseCards.length) % houseCards.length;
            renderHouse(currentHouseIndex);
        }

        houseCards.forEach(function (card, index) {
            card.addEventListener('click', function () {
                openHouseModal(index);
            });
        });

        if (housePrev) {
            housePrev.addEventListener('click', function () {
                stepHouse(-1);
            });
        }

        if (houseNext) {
            houseNext.addEventListener('click', function () {
                stepHouse(1);
            });
        }

        houseCloses.forEach(function (button) {
            button.addEventListener('click', closeHouseModal);
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setMenuState(false);
            if (lightbox && lightbox.classList.contains('is-open')) {
                lightbox.classList.remove('is-open');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('lightbox-open');
            }
            if (houseModal && houseModal.classList.contains('is-open')) {
                houseModal.classList.remove('is-open');
                houseModal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('lightbox-open');
            }
        }

        if (!lightbox || !lightbox.classList.contains('is-open')) {
            if (houseModal && houseModal.classList.contains('is-open')) {
                if (event.key === 'ArrowLeft') {
                    var housePrevControl = houseModal.querySelector('[data-house-prev]');
                    if (housePrevControl) {
                        housePrevControl.click();
                    }
                }

                if (event.key === 'ArrowRight') {
                    var houseNextControl = houseModal.querySelector('[data-house-next]');
                    if (houseNextControl) {
                        houseNextControl.click();
                    }
                }
            }

            return;
        }

        if (event.key === 'ArrowLeft') {
            var prevControl = lightbox.querySelector('[data-lightbox-prev]');
            if (prevControl) {
                prevControl.click();
            }
        }

        if (event.key === 'ArrowRight') {
            var nextControl = lightbox.querySelector('[data-lightbox-next]');
            if (nextControl) {
                nextControl.click();
            }
        }
    });
})();
