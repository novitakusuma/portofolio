var url = window.location.href;
// for sidebar menu entirely but not cover treeview
$('ul.nav a').filter(function() {
    return this.href == url;
}).addClass('active').css('background-color', '#d2d6de');
$('ul.nav a').filter(function() {
    return this.href == url;
}).attr("aria-expanded","true");
    // for treeview
$('ul.nav-collapse a').filter(function() {
    return this.href == url;
}).closest('.collapse').addClass('show');