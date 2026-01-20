/**
 * Medical Clinic Theme - Navigation JavaScript
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        // Sticky header
        var header = $('.site-header');
        var headerOffset = header.offset().top;

        $(window).on('scroll', function() {
            if ($(window).scrollTop() > headerOffset) {
                header.addClass('sticky');
            } else {
                header.removeClass('sticky');
            }
        });

        // Dropdown menus for desktop
        if ($(window).width() > 768) {
            $('.primary-menu .menu-item-has-children').on('mouseenter', function() {
                $(this).find('.sub-menu').stop(true, true).slideDown(200);
            });

            $('.primary-menu .menu-item-has-children').on('mouseleave', function() {
                $(this).find('.sub-menu').stop(true, true).slideUp(200);
            });
        }

        // Mobile menu improvements
        $('.menu-toggle').on('click', function() {
            var $toggle = $(this);
            var $menu = $('.primary-menu');

            $toggle.toggleClass('is-active');

            if ($toggle.hasClass('is-active')) {
                $menu.slideDown(300);
                $toggle.attr('aria-expanded', 'true');
            } else {
                $menu.slideUp(300);
                $toggle.attr('aria-expanded', 'false');
            }
        });

        // Close mobile menu on window resize
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('.primary-menu').removeAttr('style');
                $('.menu-toggle').removeClass('is-active').attr('aria-expanded', 'false');
            }
        });

        // Keyboard navigation for dropdowns
        $('.primary-menu a').on('focus', function() {
            $(this).parents('.menu-item-has-children').addClass('focus');
        });

        $('.primary-menu a').on('blur', function() {
            $(this).parents('.menu-item-has-children').removeClass('focus');
        });

        // ESC key to close mobile menu
        $(document).on('keyup', function(e) {
            if (e.keyCode === 27) {
                $('.primary-menu').slideUp(300);
                $('.menu-toggle').removeClass('is-active').attr('aria-expanded', 'false');
            }
        });

        // Touch support for mobile dropdowns
        if ('ontouchstart' in window) {
            $('.primary-menu .menu-item-has-children > a').on('touchstart', function(e) {
                var $parent = $(this).parent();

                if (!$parent.hasClass('touch-open')) {
                    e.preventDefault();
                    $('.menu-item-has-children').removeClass('touch-open');
                    $parent.addClass('touch-open');
                    $parent.find('.sub-menu').slideDown(200);
                }
            });
        }

        // Search form toggle
        $('.search-toggle').on('click', function(e) {
            e.preventDefault();
            var $searchForm = $('.search-form');

            if ($searchForm.is(':visible')) {
                $searchForm.slideUp(200);
            } else {
                $searchForm.slideDown(200);
                $searchForm.find('input[type="search"]').focus();
            }
        });

        // Close search form when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-toggle, .search-form').length) {
                $('.search-form').slideUp(200);
            }
        });

        // Breadcrumb navigation
        $('.breadcrumb a').on('click', function(e) {
            // Add loading state
            $(this).addClass('loading');
        });

    });

})(jQuery);