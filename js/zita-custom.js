jQuery(document).ready(function(){
 "use strict";
//-----------------------//
// loader
//-----------------------//
if(!jQuery('body').hasClass('elementor-editor-active')){
jQuery(document).ready(function(){
setTimeout(removeLoader); //wait for page load PLUS two seconds.
});
function removeLoader(){
    jQuery( ".zita_overlayloader" ).fadeOut(700, function(){
      // fadeOut complete. Remove the loading div
    jQuery(".zita-pre-loader img" ).hide(); //makes page more lightweight
    });  
  }
}
// Links of a closed mobile menu must not be reachable with the keyboard.
var menuLinks = '#zita-menu a,#zita-above-menu a,#zita-bottom-menu a,#menu-all-pages a',
    openClasses = 'mobile-menu-active mobile-above-menu-active mobile-bottom-menu-active',
    $menuTrigger = null;
function menuIsOpen(){
    return jQuery('body').is('.mobile-menu-active,.mobile-above-menu-active,.mobile-bottom-menu-active');
}
jQuery(window).on("load resize",function(){
    if(menuIsOpen()){
        return;
    }
    if(jQuery(window).width()<=1024){
        jQuery(menuLinks).attr("tabindex","-1");
    }else{
        jQuery(menuLinks).removeAttr("tabindex");
    }
});
var closeLabel = window.zitaMenuL10n ? window.zitaMenuL10n.close : 'Close menu';
jQuery('.sider').prepend(jQuery('<div class="menu-close"><span tabindex="0" role="button" class="menu-close-btn"></span></div>'));
jQuery('.menu-close-btn').attr('aria-label', closeLabel);

function closeMenu(){
    if(!menuIsOpen()){
        return;
    }
    jQuery('body').removeClass(openClasses);
    if($menuTrigger){
        $menuTrigger.trigger('focus');
    }
}
jQuery('.menu-close-btn,.zita-menu li a span.zita-menu-link').on('click', closeMenu);
jQuery('.menu-close-btn').on('keydown', function(e){
    if(e.key === 'Enter' || e.key === ' '){
        e.preventDefault();
        closeMenu();
    }
});
jQuery(document).on('keydown', function(e){
    if(e.key === 'Escape' && menuIsOpen()){
        e.preventDefault();
        closeMenu();
    }
});
// Keep the buttons' state in step however the menu gets closed (button, Escape, outside click, resize).
if(window.MutationObserver){
    new MutationObserver(function(){
        if(!menuIsOpen()){
            jQuery('.menu-btn[aria-expanded="true"]').not('#bar-menu-btn').attr('aria-expanded','false');
            if(jQuery(window).width()<=1024){
                jQuery(menuLinks).attr("tabindex","-1");
            }
        }
    }).observe(document.body, {attributes:true, attributeFilter:['class']});
}
zitamenu.modalMenu.init();

function openMenu($button, position, bodyClass, menus){
    $menuTrigger = $button;
    jQuery('body').addClass(bodyClass);
    jQuery(menus).removeClass('hide-menu').find('a').attr("tabindex","0");
    jQuery('.sider.above,.sider.main,.sider.bottom').addClass('zita-menu-hide');
    jQuery('.sider.'+position).removeClass('zita-menu-hide');
    $button.attr('aria-expanded','true');
    jQuery('.sider.'+position+' .menu-close-btn').first().trigger('focus');
}
// Buttons fire "click" for Enter and Space too.
jQuery('.menu-btn-abv').on('click', function(e){
    e.preventDefault();
    openMenu(jQuery(this),'above','mobile-above-menu-active','#zita-above-menu');
});
jQuery('#menu-btn').on('click', function(e){
    e.preventDefault();
    openMenu(jQuery(this),'main','mobile-menu-active','#zita-menu,#menu-all-pages');
});
jQuery('.menu-btn-btm').on('click', function(e){
    e.preventDefault();
    openMenu(jQuery(this),'bottom','mobile-menu-active','#zita-bottom-menu');
});
 // deafult menu
jQuery(document).ready(function(){
             jQuery("#menu-all-pages.zita-menu").zitaResponsiveMenu({
                 resizeWidth:'1024', // Set the same in Media query       
                 animationSpeed:'fast', //slow, medium, fast
                 accoridonExpAll:true//Expands all the accordion menu on click
             });       
        });
// main-menu-script
jQuery(document).ready(function (){
  if(jQuery("body").hasClass('mhdfull')){
            jQuery(".main-header #zita-menu").zitaResponsiveMenu({
                 resizeWidth:'2400', // Set the same in Media query       
                 animationSpeed:'medium', //slow, medium, fast
                 accoridonExpAll:true//Expands all the accordion menu on click
            }); 
          }else{
           jQuery(".main-header #zita-menu").zitaResponsiveMenu({
                 resizeWidth:'1024', // Set the same in Media query       
                 animationSpeed:'medium', //slow, medium, fast
                 accoridonExpAll:true//Expands all the accordion menu on click
            });
          }     
      });
// above-menu-script
jQuery(document).ready(function (){
             jQuery("#zita-above-menu").zitaResponsiveMenu({
                 resizeWidth:'1024', // Set the same in Media query       
                 animationSpeed:'medium', //slow, medium, fast
                 accoridonExpAll:true//Expands all the accordion menu on click
             });      
         });
// bottom-menu-script
jQuery(document).ready(function (){
             jQuery("#zita-bottom-menu").zitaResponsiveMenu({
                 resizeWidth:'1024', // Set the same in Media query       
                 animationSpeed:'medium', //slow, medium, fast
                 accoridonExpAll:true//Expands all the accordion menu on click
             });
             
         });
//**********************/
// header and footer search boxes
//**********************/
jQuery(".searchfrom .search-btn").on("click", function(e){
    e.preventDefault();
    e.stopPropagation();
    var $button = jQuery(this),
        open = $button.attr('aria-expanded') !== 'true',
        $form = $button.closest('.searchfrom').find('form');
    $button.attr('aria-expanded', open ? 'true' : 'false');
    $button.find('.fa').toggleClass('fa-search', !open).toggleClass('fa-close', open);
    $form.stop(true, true).slideToggle(300, function(){
        if(open){
            $form.find('input[type="text"]').trigger('focus');
        }
    });
});
/*------------------------------------------------/*
* masnory
/*------------------------------------------------*/
if( jQuery('.zta-masnory').length > 0 ){
   jQuery(window).on('load', function(){
   jQuery('.zta-masnory').masonry({
     itemSelector: '.post',
     isFitWidth:false,
     columnWidth: '.post',
     percentPosition: true
    }).imagesLoaded(function(){
    jQuery('.zta-masnory').masonry('reloadItems');
    });
    jQuery(window).resize(function (){
    jQuery('.zta-masnory').masonry('bindResize')
    });
 });
}
/**************************************************/
// Show-hide Scroll to top & move-to-top arrow
/**************************************************/
const $backtotop = jQuery("#back-to-top");
if ($backtotop.length && $backtotop.val() === 'on'){
  jQuery("body").prepend("<a id='move-to-top' class='animate' href='#'><i class='fa fa-angle-up' aria-hidden='true'></i></a>");
  jQuery('#move-to-top').attr('aria-label', window.zitaMenuL10n ? window.zitaMenuL10n.top : 'Back to top'); 
  var scrollDes = 'html,body';  
  /*Opera does a strange thing if we use 'html' and 'body' together so my solution is to do the UA sniffing thing*/
  if(navigator.userAgent.match(/opera/i)){
    scrollDes = 'html';
  }
  //show ,hide
  jQuery(window).scroll(function (){
    if(jQuery(this).scrollTop() > 160){
      jQuery('#move-to-top').addClass('filling').removeClass('hiding');
    }else{
      jQuery('#move-to-top').removeClass('filling').addClass('hiding');
    }
  });
  jQuery('#move-to-top').click(function(){
      jQuery("html, body").animate({ scrollTop: 0 }, 600);
      return false;
  });
}
/**************************************************/
// Admin-bar height calculate
/**************************************************/
(function(jQuery){
    'use strict';
    jQuery(document).ready(function() {
        // if adminbar exist (should check for visible?) then add margin to our navbar
        var $wpAdminBar = jQuery('#wpadminbar');
        if ($wpAdminBar.length) {
           jQuery('header.mhdrleftpan,header.mhdrrightpan').css('margin-top',$wpAdminBar.height()+'px');
        }
    });
})(jQuery);
/**************************************************/
//mobile pan class activate
/**************************************************/
jQuery('.pan-icon,#bar-menu-btn').click(function (e){
e.preventDefault();
jQuery('body').toggleClass('mobile-pan-active');
jQuery('body').removeClass('cart-pan-active');
jQuery('.zita-menu li a span.zita-menu-link').click(function (e){
jQuery('body').removeClass('mobile-pan-active');
});
});
/**************************************************/
//mobile pan class activate
/**************************************************/
jQuery('header.mhdrleftpan .cart-contents,header.mhdrrightpan .cart-contents,header.mhdminbarleft .cart-contents,header.mhdminbarright .cart-contents,header.mhdminbarbtm .cart-contents').click(function (e){
e.preventDefault();
jQuery('body').toggleClass('cart-pan-active');
jQuery('body').find('.zita-cart').prepend('<div class="cart-close"><a class="cart-close-btn"></a></div>');
jQuery('.cart-close a').click(function (e){
jQuery('body').removeClass('cart-pan-active');
});
});

});

/**************************************************/
//Header sticky
/**************************************************/
if(jQuery("header.zta-above-stick-hdr").length!=''||jQuery("header.zta-main-stick-hdr").length!=''||jQuery("header.zta-bottom-stick-hdr").length!=''){
const $el = jQuery("#header-scroll-down-hide");
if ($el.length && $el.val() === 'on') {
  var position = jQuery(window).scrollTop(); 
  var $headerBar = jQuery('header').height();
  var $mainheader = jQuery('header.zta-main-stick-hdr .main-header').height() || 0;
 var $topheader = jQuery('header.zta-main-stick-hdr .top-header').height() || 0;
 var $bottomheader = jQuery('header.zta-main-stick-hdr .bottom-header').height() || 0;
 var $tl$headerBar = $mainheader + $topheader +$bottomheader;
// should start at 0
jQuery(window).scroll(function() {
    var scroll = jQuery(window).scrollTop();
    if(scroll > position || scroll < $headerBar) {
    jQuery("header.zta-above-stick-hdr,header.zta-main-stick-hdr,header.zta-bottom-stick-hdr").removeClass("shrink");
    jQuery('#content,.elementor').css('margin-top',0+'px');
    }else{
    jQuery("header.zta-above-stick-hdr,header.zta-main-stick-hdr,header.zta-bottom-stick-hdr").addClass("shrink");
    if(jQuery('header.zta-transparent-header').length!=''){
          jQuery('#content,.elementor').css('margin-top',0+'px');
       }else{
         if(jQuery('body.elementor-page').length!=''){
                       jQuery('.elementor').css('margin-top',$tl$headerBar+'px');
              }else{
                      jQuery('#content').css('margin-top',$tl$headerBar+'px');
              }
         
       }
    }
    position = scroll;
});
}else{
jQuery(document).on("scroll", function(){
var $headerBar = jQuery('header').height();
var $mainheader = jQuery('header.zta-main-stick-hdr .main-header').height() || 0;
var $topheader = jQuery('header.zta-main-stick-hdr .top-header').height() || 0;
var $bottomheader = jQuery('header.zta-main-stick-hdr .bottom-header').height() || 0;
 var $tl$headerBar = $mainheader + $topheader +$bottomheader;
var $totalheaderBar = $headerBar + 20;
  if(jQuery(document).scrollTop() > $totalheaderBar){
      jQuery("header.zta-above-stick-hdr,header.zta-main-stick-hdr,header.zta-bottom-stick-hdr").addClass("shrink");
        if(jQuery('header.zta-transparent-header').length!=''){
          jQuery('#content,.elementor').css('margin-top',0+'px');
       }else{
         if(jQuery('body.elementor-page').length!=''){
                       jQuery('.elementor').css('margin-top',$tl$headerBar +'px');
              }else{
                      jQuery('#content').css('margin-top',$tl$headerBar +'px');
              }
       }
    }else{
      jQuery("header.zta-above-stick-hdr,header.zta-main-stick-hdr,header.zta-bottom-stick-hdr").removeClass("shrink");
      jQuery('#content,.elementor').css('margin-top',0+'px');

  } 
});
}
}
// wp nav menu widget last item
jQuery(document).ready(function(){
jQuery(".widget_nav_menu .main-header-btn").remove();
});

// add class elementor sidebar

jQuery(document).ready(function(){
if(jQuery('.elementor-widget-container').length!=''){
jQuery('.elementor-widget-container').addClass('widget-area');
}
});

/* -----------------------------------------------------------------------------------------------
  Modal Menu
--------------------------------------------------------------------------------------------------- */
var zitamenu = zitamenu || {};

zitamenu.modalMenu = {

  init: function() {
   
    this.keepFocusInModal();
  },
  keepFocusInModal: function() {
    var _doc = document;
    _doc.addEventListener( 'keydown', function( event ) {
      var modal, elements, activeEl, lastEl, firstEl, tabKey, shiftKey;
        if( jQuery('body').is('.mobile-menu-active,.mobile-above-menu-active,.mobile-bottom-menu-active') ){
        modal = _doc.querySelector( '.sider:not(.zita-menu-hide)' );
        if ( ! modal ) {
          return;
        }
        // Everything reachable inside the open panel, in document order.
        elements = Array.prototype.slice.call( modal.querySelectorAll( 'a, button, input, [tabindex="0"]' ) ).filter( function( element ) {
          return element.tabIndex >= 0 && element.getClientRects().length > 0;
        } );
        if ( ! elements.length ) {
          return;
        }

        lastEl = elements[ elements.length - 1 ];
        firstEl = elements[0];
        activeEl = _doc.activeElement;
        tabKey = event.keyCode === 9;
        shiftKey = event.shiftKey;

        if ( ! shiftKey && tabKey && lastEl === activeEl ) {
          event.preventDefault();
          firstEl.focus();
        }

        if ( shiftKey && tabKey && firstEl === activeEl ) {
          event.preventDefault();
          lastEl.focus();
        }
      }
    } );
  }
}; // zitamenu.modalMenu