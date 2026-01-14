// ==================== NAVBAR ANIMATED UNDERLINE INDICATOR ====================
$(document).ready(function() {
    const navLinks = $('.navbar-nav .nav-link');
    const navIndicator = $('<div class="nav-indicator"></div>');
    $('.navbar-nav').append(navIndicator);

    // Function to update indicator position
    function updateIndicator($activeLink) {
        if ($activeLink.length) {
            const linkOffset = $activeLink.position().left;
            const linkWidth = $activeLink.outerWidth();
            
            navIndicator.css({
                left: linkOffset + 'px',
                width: linkWidth + 'px'
            });
        }
    }

    // Set initial position on page load (Beranda)
    const $initialActive = navLinks.first();
    $initialActive.addClass('active');
    setTimeout(() => updateIndicator($initialActive), 100);

    // Smooth scroll on nav click
    navLinks.on('click', function(e) {
        const href = $(this).attr('href');
        
        if (href && href.startsWith('#')) {
            e.preventDefault();
            
            // Remove active from all, add to clicked
            navLinks.removeClass('active');
            $(this).addClass('active');
            updateIndicator($(this));
            
            // Smooth scroll
            const target = $(href);
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
            
            // Close mobile menu if open
            if ($('.navbar-collapse').hasClass('show')) {
                $('.navbar-collapse').collapse('hide');
            }
        }
    });

    // Update indicator on scroll (ScrollSpy)
    $(window).on('scroll', function() {
        const scrollPos = $(window).scrollTop() + 100;
        
        $('section[id]').each(function() {
            const section = $(this);
            const sectionTop = section.offset().top;
            const sectionBottom = sectionTop + section.outerHeight();
            const sectionId = section.attr('id');
            
            if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
                navLinks.removeClass('active');
                const $activeLink = $(`.nav-link[href="#${sectionId}"]`);
                $activeLink.addClass('active');
                updateIndicator($activeLink);
            }
        });
    });

    // Recalculate on window resize
    $(window).on('resize', function() {
        const $activeLink = $('.nav-link.active');
        updateIndicator($activeLink);
    });
});

// ==================== NAVBAR SCROLL EFFECT ====================
$(window).on('scroll', function() {
    const navbar = $('.navbar-majestic');
    if ($(window).scrollTop() > 50) {
        navbar.addClass('scrolled');
    } else {
        navbar.removeClass('scrolled');
    }
});

// ==================== CAROUSEL INITIALIZATION ====================
$(document).ready(function() {
    $('#carouselExampleControls').carousel({
        interval: 5000,
        ride: 'carousel',
        pause: 'hover'
    });
});

// ==================== INFINITE LOOP CARD SLIDER ====================
$(document).ready(function() {
    const sliderTrack = $('#sliderTrack');
    const cards = $('.slider-card');
    const prevBtn = $('#prevBtn');
    const nextBtn = $('#nextBtn');
    const indicatorsContainer = $('#indicators');
    
    if (sliderTrack.length && cards.length > 0) {
        const totalCards = cards.length;
        let currentIndex = 0;
        const cardWidth = 380 + 32; // card width + gap
        let isAnimating = false;

        // Clone cards for infinite loop
        const firstClone = cards.first().clone().addClass('clone');
        const lastClone = cards.last().clone().addClass('clone');
        sliderTrack.append(firstClone);
        sliderTrack.prepend(lastClone);

        // Recalculate after cloning
        const allCards = sliderTrack.find('.slider-card');
        
        // Create indicators (only for original cards)
        for (let i = 0; i < totalCards; i++) {
            const dot = $('<div class="indicator-dot"></div>');
            if (i === currentIndex) dot.addClass('active');
            dot.on('click', function() {
                if (!isAnimating) goToSlide(i);
            });
            indicatorsContainer.append(dot);
        }
        
        const indicators = $('.indicator-dot');

        // Update slider position
        function updateSlider(animate = true) {
            const offset = (currentIndex + 1) * cardWidth; // +1 because of prepended clone
            const centerOffset = (sliderTrack.parent().width() / 2) - (380 / 2);
            
            if (animate) {
                sliderTrack.css('transition', 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)');
            } else {
                sliderTrack.css('transition', 'none');
            }
            
            sliderTrack.css('transform', `translateX(${centerOffset - offset}px)`);
            
            // Update card states
            allCards.removeClass('center');
            allCards.eq(currentIndex + 1).addClass('center'); // +1 for clone offset
            
            // Update indicators
            indicators.removeClass('active');
            indicators.eq(currentIndex).addClass('active');
        }

        // Go to specific slide
        function goToSlide(index, animate = true) {
            if (isAnimating) return;
            isAnimating = true;
            
            currentIndex = index;
            updateSlider(animate);
            
            setTimeout(() => {
                isAnimating = false;
            }, 600);
        }

        // Next button - Infinite Loop
        nextBtn.on('click', function() {
            if (isAnimating) return;
            isAnimating = true;
            
            currentIndex++;
            updateSlider(true);
            
            // Check if we've reached the clone at the end
            setTimeout(() => {
                if (currentIndex >= totalCards) {
                    currentIndex = 0;
                    updateSlider(false); // Jump instantly to real first card
                }
                isAnimating = false;
            }, 600);
        });

        // Previous button - Infinite Loop
        prevBtn.on('click', function() {
            if (isAnimating) return;
            isAnimating = true;
            
            currentIndex--;
            updateSlider(true);
            
            // Check if we've reached the clone at the beginning
            setTimeout(() => {
                if (currentIndex < 0) {
                    currentIndex = totalCards - 1;
                    updateSlider(false); // Jump instantly to real last card
                }
                isAnimating = false;
            }, 600);
        });

        // Initialize position
        updateSlider(false);

        // Handle window resize
        $(window).on('resize', function() {
            updateSlider(false);
        });

        // Auto-play (optional - uncomment to enable)
        /*
        setInterval(function() {
            if (!isAnimating) {
                nextBtn.trigger('click');
            }
        }, 5000);
        */
    }
});

// ==================== SMOOTH SCROLL FOR ALL ANCHOR LINKS ====================
$('a[href^="#"]').on('click', function(e) {
    const href = $(this).attr('href');
    
    // Don't prevent default for dropdown toggles
    if ($(this).hasClass('dropdown-toggle')) {
        return;
    }
    
    // Check if href is valid
    if (href && href !== '#' && $(href).length) {
        e.preventDefault();
        
        const target = $(href);
        const navbarHeight = $('.navbar-majestic').outerHeight();
        const targetPosition = target.offset().top - navbarHeight;
        
        $('html, body').animate({
            scrollTop: targetPosition
        }, 800);
    }
});

// ==================== AOS ANIMATION INITIALIZATION ====================
$(document).ready(function() {
    AOS.init({
        duration: 1000,
        once: false,
        mirror: true,
        offset: 100
    });
});

// ==================== PARALLAX EFFECT FOR CTA SECTION ====================
$(window).on('scroll', function() {
    const scrolled = $(window).scrollTop();
    const parallaxSection = $('.cta-parallax');
    
    if (parallaxSection.length) {
        const parallaxOffset = parallaxSection.offset().top;
        const parallaxHeight = parallaxSection.outerHeight();
        
        // Only apply parallax when section is in view
        if (scrolled + $(window).height() > parallaxOffset && scrolled < parallaxOffset + parallaxHeight) {
            const yPos = -(scrolled - parallaxOffset) * 0.5;
            $('.cta-bg-image').css('transform', `translateY(${yPos}px)`);
        }
    }
});

// ==================== LOADING ANIMATION ====================
$(window).on('load', function() {
    $('body').addClass('loaded');
});

// ==================== INTERSECTION OBSERVER FOR ANIMATIONS ====================
if ('IntersectionObserver' in window) {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                $(entry.target).addClass('fade-in-visible');
            }
        });
    }, observerOptions);

    // Observe elements
    $('.schedule-card, .slider-card').each(function() {
        observer.observe(this);
    });
}

// ==================== DROPDOWN FUNCTIONALITY (Bootstrap 4.6) ====================
$(document).ready(function() {
    $('.dropdown-toggle').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const $menu = $(this).next('.dropdown-menu');
        
        // Close other dropdowns
        $('.dropdown-menu').not($menu).removeClass('show');
        
        // Toggle this dropdown
        $menu.toggleClass('show');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.dropdown').length) {
            $('.dropdown-menu').removeClass('show');
        }
    });
});

// ==================== FORM VALIDATION (for Registration Page) ====================
$(document).ready(function() {
    // Add Member Button
    $('#addMember, #addMemberBtn').on('click', function() {
        const newRow = `
        <div class="member-row member-entry border p-3 mb-3 bg-white position-relative rounded shadow-sm animate__animated animate__fadeIn">
            <button type="button" class="btn btn-danger btn-sm remove-member" style="position:absolute; top:10px; right:10px;">&times;</button>
            <div class="row">
                <div class="col-md-5 form-group">
                    <label class="required">Nama Lengkap</label>
                    <input type="text" name="member_nama[]" class="form-control" required>
                </div>
                <div class="col-md-3 form-group">
                    <label class="required">Hub. Keluarga</label>
                    <select name="member_hub[]" class="form-control" required>
                        <option value="Istri">Istri</option>
                        <option value="Anak" selected>Anak</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>Email</label>
                    <input type="email" name="member_email[]" class="form-control">
                </div>
            </div>
        </div>`;
        
        $('#memberContainer, #membersWrapper').append(newRow);
        AOS.refresh();
    });

    // Remove Member Logic
    $(document).on('click', '.remove-member', function() {
        $(this).closest('.member-row, .member-entry').remove();
    });

    // Bootstrap Form Validation
    $('form.needs-validation').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});

// ==================== SCROLL TO TOP BUTTON (Optional) ====================
$(document).ready(function() {
    // Create scroll to top button
    const scrollBtn = $('<button class="scroll-to-top"><i class="fas fa-arrow-up"></i></button>');
    $('body').append(scrollBtn);

    // Show/hide on scroll
    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 300) {
            scrollBtn.addClass('show');
        } else {
            scrollBtn.removeClass('show');
        }
    });

    // Scroll to top on click
    scrollBtn.on('click', function() {
        $('html, body').animate({ scrollTop: 0 }, 800);
    });
});

// Add CSS for scroll to top button
const scrollBtnStyle = `
<style>
.scroll-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #C5A059 0%, #B8935A 100%);
    color: white;
    border: none;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(197, 160, 89, 0.3);
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.scroll-to-top.show {
    opacity: 1;
    visibility: visible;
}

.scroll-to-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(197, 160, 89, 0.5);
}
</style>
`;
$('head').append(scrollBtnStyle);

// ==================== CONSOLE MESSAGE ====================
console.log('%c✝️ GPIB Penabur Majestic', 'font-size: 24px; font-weight: bold; color: #C5A059;');
console.log('%cSoli Deo Gloria - Glory to God Alone', 'font-size: 14px; color: #666;');
console.log('%cWebsite developed with ❤️ for the Kingdom', 'font-size: 12px; color: #999;');

// ==================== PRELOADER (Optional) ====================
$(document).ready(function() {
    const preloader = `
    <div id="preloader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: linear-gradient(135deg, #2C2C2C 0%, #1a1a1a 100%); z-index: 9999; display: flex; align-items: center; justify-content: center; flex-direction: column;">
        <div style="width: 60px; height: 60px; border: 4px solid rgba(197, 160, 89, 0.3); border-top-color: #C5A059; border-radius: 50%; animation: spin 1s linear infinite;"></div>
        <p style="color: #C5A059; margin-top: 20px; font-family: 'Playfair Display', serif; font-size: 1.2rem; letter-spacing: 2px;">GPIB Penabur</p>
    </div>
    <style>
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    </style>
    `;
    
    // Uncomment to enable preloader
    // $('body').prepend(preloader);
    
    $(window).on('load', function() {
        $('#preloader').fadeOut(500, function() {
            $(this).remove();
        });
    });
});

// ==================== PREVENT FLASH OF UNSTYLED CONTENT ====================
$(document).ready(function() {
    $('body').css('opacity', '0');
    setTimeout(function() {
        $('body').animate({ opacity: 1 }, 500);
    }, 100);
});