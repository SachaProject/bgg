/* interrupteur de la sidebar */
$(document).ready(function () {
    var sideslider = $('#toggleButton');
    var sel = sideslider.attr('data-target');
    var sel2 = sideslider.attr('data-target-2');
    var btnon = $('#toggleOn');
    var btnoff = $('#toggleOff');
    var valeur = getCookie("interrupteur");
    if ("off" === valeur) {
        $(sel).toggleClass('in');
        $(sel2).toggleClass('out');
        $(btnon).toggleClass('collapse');
        $(btnoff).toggleClass('collapse');
    }
    sideslider.click(function (event) {
        $(sel).toggleClass('in');
        $(sel2).toggleClass('out');
        $(btnon).toggleClass('collapse');
        $(btnoff).toggleClass('collapse');
        // si le mot collapse n'est pas présent (position -1) dans la class
        if (0 > $(btnon).attr("class").indexOf("collapse"))
            valeur = 'on';
        else
            valeur = 'off';
        setCookie("interrupteur", valeur);
    });
});
/* Gestion du cookie pour gérer l'interrupteur */
// écrit un cookie
function setCookie(sName, sValue) {
    var today = new Date(), expires = new Date();
    expires.setTime(today.getTime() + (24 * 60 * 60 * 1000));
    document.cookie = sName + "=" + sValue + ";expires=" + expires.toGMTString();
}

//nettoie un cookie car il peut contenir + à la place d'espace
function cleanString(sString) {
    return sString.replace(/(\+)/g, " ");
}
//lire un cookie
function getCookie(sName) {
    var cookContent = document.cookie, cookEnd, i, j;
    var sName = sName + "=";
    for (var i = 0, c = cookContent.length; i < c; i++) {
        j = i + sName.length;
        if (cookContent.substring(i, j) === sName) {
            cookEnd = cookContent.indexOf(";", j);
            if (cookEnd === -1) {
                cookEnd = cookContent.length;
            }
            return decodeURIComponent(cookContent.substring(j, cookEnd));
        }
    }
    return null;
}
/* fin */

