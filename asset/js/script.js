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

// ==================== SEAMLESS INFINITE CARD SLIDER - ALWAYS CENTERED ====================
document.addEventListener('DOMContentLoaded', function() {
    const sliderTrack = document.getElementById('sliderTrack');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const indicatorsContainer = document.getElementById('indicators');
    
    if (!sliderTrack) return;
    
    const originalCards = Array.from(document.querySelectorAll('.slider-card'));
    
    if (originalCards.length === 0) return;
    
    const cardWidth = 380; // Actual card width
    const cardGap = 32; // Gap between cards (2rem = 32px)
    const cardTotalWidth = cardWidth + cardGap;
    
    let currentIndex = 0;
    let isTransitioning = false;
    
    // Clone cards for seamless loop (3 sets: prev, current, next)
    function setupInfiniteLoop() {
        // Clear existing content
        sliderTrack.innerHTML = '';
        
        // Create 3 sets of cards: [clone-end] [original] [clone-start]
        const clonesBefore = originalCards.map(card => card.cloneNode(true));
        const clonesAfter = originalCards.map(card => card.cloneNode(true));
        
        // Append in order: clones-before, originals, clones-after
        clonesBefore.forEach(clone => sliderTrack.appendChild(clone));
        originalCards.forEach(card => sliderTrack.appendChild(card));
        clonesAfter.forEach(clone => sliderTrack.appendChild(clone));
        
        // Set initial position to show original cards (start at middle set)
        currentIndex = originalCards.length;
        updateSliderPosition(false); // No transition on init
    }
    
    // Create indicators
    function createIndicators() {
        if (!indicatorsContainer) return;
        
        indicatorsContainer.innerHTML = '';
        originalCards.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('indicator-dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(index));
            indicatorsContainer.appendChild(dot);
        });
    }
    
    // Update slider position - ALWAYS CENTER THE ACTIVE CARD
    function updateSliderPosition(withTransition = true) {
        const allCards = sliderTrack.querySelectorAll('.slider-card');
        const sliderWrapper = sliderTrack.parentElement;
        
        // Calculate center offset
        const wrapperWidth = sliderWrapper.offsetWidth;
        const centerOffset = wrapperWidth / 2; // Center of viewport
        const cardCenterOffset = cardWidth / 2; // Center of card
        
        // Calculate how far to move the track
        // We want the current card's center to align with viewport center
        const currentCardPosition = currentIndex * cardTotalWidth;
        const translateX = centerOffset - cardCenterOffset - currentCardPosition;
        
        // Toggle transition
        if (withTransition) {
            sliderTrack.style.transition = 'transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        } else {
            sliderTrack.style.transition = 'none';
        }
        
        sliderTrack.style.transform = `translateX(${translateX}px)`;
        
        // Update card states (center highlighting)
        allCards.forEach((card, index) => {
            card.classList.remove('center');
            if (index === currentIndex) {
                card.classList.add('center');
            }
        });
        
        // Update indicators based on real position
        updateIndicators();
    }
    
    // Update indicators
    function updateIndicators() {
        if (!indicatorsContainer) return;
        
        const indicators = indicatorsContainer.querySelectorAll('.indicator-dot');
        const realIndex = getRealIndex(currentIndex);
        
        indicators.forEach((dot, index) => {
            dot.classList.remove('active');
            if (index === realIndex) {
                dot.classList.add('active');
            }
        });
    }
    
    // Get real index (wrapping logic)
    function getRealIndex(index) {
        const total = originalCards.length;
        if (index < total) return total - 1 - (total - 1 - index);
        if (index >= total * 2) return index - total * 2;
        return index - total;
    }
    
    // Handle seamless loop reset
    function handleLoopReset() {
        const total = originalCards.length;
        
        // If at cloned end, jump to real start
        if (currentIndex >= total * 2) {
            currentIndex = total;
            updateSliderPosition(false); // Jump without animation
        }
        
        // If at cloned start, jump to real end
        if (currentIndex < total) {
            currentIndex = total * 2 - 1;
            updateSliderPosition(false); // Jump without animation
        }
    }
    
    // Go to next slide
    function nextSlide() {
        if (isTransitioning) return;
        
        isTransitioning = true;
        currentIndex++;
        updateSliderPosition(true);
        
        // Wait for transition to complete, then check for loop reset
        setTimeout(() => {
            handleLoopReset();
            isTransitioning = false;
        }, 500);
    }
    
    // Go to previous slide
    function prevSlide() {
        if (isTransitioning) return;
        
        isTransitioning = true;
        currentIndex--;
        updateSliderPosition(true);
        
        // Wait for transition to complete, then check for loop reset
        setTimeout(() => {
            handleLoopReset();
            isTransitioning = false;
        }, 500);
    }
    
    // Go to specific slide (from indicator)
    function goToSlide(realIndex) {
        if (isTransitioning) return;
        
        isTransitioning = true;
        // Convert real index to current index (accounting for clones)
        currentIndex = realIndex + originalCards.length;
        updateSliderPosition(true);
        
        setTimeout(() => {
            isTransitioning = false;
        }, 500);
    }
    
    // Event listeners
    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }
    
    // Initialize
    setupInfiniteLoop();
    createIndicators();
    
    // Handle window resize - RECALCULATE CENTER
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            updateSliderPosition(false); // Recalculate without transition
        }, 250);
    });
    
    // Optional: Auto-play
    let autoPlayInterval;
    function startAutoPlay(interval = 5000) {
        stopAutoPlay();
        autoPlayInterval = setInterval(nextSlide, interval);
    }
    
    function stopAutoPlay() {
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
        }
    }
    
    // Pause auto-play on hover
    const sliderContainer = sliderTrack.parentElement.parentElement;
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoPlay);
        sliderContainer.addEventListener('mouseleave', () => {
            // Uncomment to enable auto-play
            // startAutoPlay();
        });
    }
    
    // Uncomment to start auto-play on load
    // startAutoPlay();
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

// ==================== DYNAMIC STATS COUNTER - ENHANCED VERSION ====================

/**
 * Fetch real-time statistics from database
 * This function is called when the stats section comes into view
 */
function fetchStats() {
    const totalKKElement = document.getElementById('totalKK');
    const totalSectorsElement = document.getElementById('totalSectors');
    
    // Add loading state
    if (totalKKElement) {
        totalKKElement.classList.add('loading');
        totalKKElement.textContent = '...';
    }
    if (totalSectorsElement) {
        totalSectorsElement.classList.add('loading');
        totalSectorsElement.textContent = '...';
    }
    
    // Fetch data from API with timeout
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 5000); // 5 second timeout
    
    fetch('get_stats.php', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        signal: controller.signal,
        cache: 'no-cache'
    })
        .then(response => {
            clearTimeout(timeoutId);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Set target values and animate
                if (totalKKElement) {
                    totalKKElement.setAttribute('data-target', data.total_kk);
                    animateCounter(totalKKElement, data.total_kk);
                }
                
                if (totalSectorsElement) {
                    totalSectorsElement.setAttribute('data-target', data.total_sectors);
                    animateCounter(totalSectorsElement, data.total_sectors);
                }
                
                // Log success (optional - remove in production)
                console.log('✅ Stats loaded:', {
                    families: data.total_kk,
                    sectors: data.total_sectors,
                    members: data.total_members || 'N/A',
                    timestamp: data.timestamp
                });
                
                // Optional: Display last update time
                updateLastRefreshTime(data.timestamp);
                
            } else {
                throw new Error(data.error || 'Failed to fetch stats');
            }
        })
        .catch(error => {
            clearTimeout(timeoutId);
            
            console.error('❌ Error fetching stats:', error);
            
            // Display error state
            if (totalKKElement) {
                totalKKElement.textContent = '--';
                totalKKElement.classList.remove('loading');
                totalKKElement.classList.add('error');
            }
            if (totalSectorsElement) {
                totalSectorsElement.textContent = '--';
                totalSectorsElement.classList.remove('loading');
                totalSectorsElement.classList.add('error');
            }
            
            // Retry after 10 seconds if it's a network error
            if (error.name !== 'AbortError') {
                setTimeout(() => {
                    console.log('🔄 Retrying stats fetch...');
                    fetchStats();
                }, 10000);
            }
        });
}

/**
 * Animated counter function with easing
 * @param {HTMLElement} element - The element to animate
 * @param {number} target - The target number
 */
function animateCounter(element, target) {
    if (!element) return;
    
    let current = 0;
    const increment = target / 100; // Divide into 100 steps
    const duration = 2000; // 2 seconds
    const stepTime = duration / 100;
    
    // Remove loading state
    element.classList.remove('loading');
    element.classList.remove('error');
    
    // Easing function for smooth animation
    const easeOutQuad = (t) => t * (2 - t);
    
    let step = 0;
    const timer = setInterval(() => {
        step++;
        const progress = step / 100;
        const easedProgress = easeOutQuad(progress);
        current = Math.floor(easedProgress * target);
        
        if (step >= 100) {
            element.textContent = target;
            clearInterval(timer);
            
            // Add completion animation
            element.classList.add('count-complete');
            setTimeout(() => element.classList.remove('count-complete'), 500);
        } else {
            element.textContent = current;
        }
    }, stepTime);
}

/**
 * Intersection Observer for stats animation trigger
 * Only animates when user scrolls to the stats section
 */
function initStatsObserver() {
    const statsSection = document.querySelector('.stats-majestic');
    
    if (!statsSection) {
        console.warn('⚠️ Stats section not found');
        return;
    }
    
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px'
    };
    
    let hasAnimated = false;
    
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                console.log('📊 Stats section in view - loading data...');
                fetchStats();
                hasAnimated = true;
                
                // Setup auto-refresh every 30 seconds (optional)
                startStatsAutoRefresh(30000); // 30 seconds
            }
        });
    }, observerOptions);
    
    statsObserver.observe(statsSection);
}

/**
 * Auto-refresh statistics at specified interval
 * @param {number} interval - Refresh interval in milliseconds (default: 30000 = 30 seconds)
 */
let statsRefreshInterval = null;

function startStatsAutoRefresh(interval = 30000) {
    // Clear any existing interval
    if (statsRefreshInterval) {
        clearInterval(statsRefreshInterval);
    }
    
    // Set up new interval
    statsRefreshInterval = setInterval(() => {
        console.log('🔄 Auto-refreshing stats...');
        fetchStats();
    }, interval);
    
    console.log(`⏱️ Stats auto-refresh enabled (every ${interval / 1000} seconds)`);
}

/**
 * Stop auto-refresh (call when needed)
 */
function stopStatsAutoRefresh() {
    if (statsRefreshInterval) {
        clearInterval(statsRefreshInterval);
        statsRefreshInterval = null;
        console.log('⏸️ Stats auto-refresh stopped');
    }
}

/**
 * Update last refresh time display (optional)
 * Add a small element in your HTML to show this
 */
function updateLastRefreshTime(timestamp) {
    const lastUpdateElement = document.getElementById('stats-last-update');
    if (lastUpdateElement && timestamp) {
        const date = new Date(timestamp);
        const timeString = date.toLocaleTimeString('id-ID');
        lastUpdateElement.textContent = `Terakhir diperbarui: ${timeString}`;
    }
}

/**
 * Manual refresh button handler (optional)
 * Add a refresh button in your stats section if needed
 */
function refreshStatsManually() {
    console.log('🔄 Manual refresh triggered');
    
    // Visual feedback
    const refreshBtn = document.getElementById('stats-refresh-btn');
    if (refreshBtn) {
        refreshBtn.classList.add('spinning');
        setTimeout(() => refreshBtn.classList.remove('spinning'), 2000);
    }
    
    fetchStats();
}

// ==================== INITIALIZATION ====================

/**
 * Initialize on page load
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Statistics module initialized');
    initStatsObserver();
});

/**
 * Optional: Stop auto-refresh when user leaves the page
 */
window.addEventListener('beforeunload', function() {
    stopStatsAutoRefresh();
});

/**
 * Optional: Pause auto-refresh when tab is not visible (save resources)
 */
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        stopStatsAutoRefresh();
        console.log('👁️ Tab hidden - stats refresh paused');
    } else {
        startStatsAutoRefresh(30000);
        console.log('👁️ Tab visible - stats refresh resumed');
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initStatsObserver();
});

