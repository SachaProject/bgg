// Activation du formulaire nouvelle partie
$("#formulairePartie").on('shown.bs.modal', function () {
    // on récupère la balise UL où l'on va ranger la liste des joueurs
    var ulJoueurs = $("#uljoueur");
    // on la vide
    ulJoueurs.empty();
    // on récupère la liste des case à cocher
    var lesJoueurs = $('#lesjoueurs input');
    var index = 0;
    lesJoueurs.each(function () {
        if ($(this).is(':checked')) { // s'il est coché
            // on l'ajoute dans notre formulaire 
            ulJoueurs.append('<div class="form-group-sm col-sm-4"><label for="' + $(this).attr("name") + '">'
                    + $(this).attr('name')
                    + '</label><input type="text" class="form-control" required \n\
                                name ="rang[' + index + ']"  placeholder="rang"\n\
                                id="' + $(this).attr("id")
                    + '"><input type="hidden" name="idJ[' + index + ']" \n\
                            value="' + $(this).attr("id").slice(11) + '"></div>');
            index++;
        }
    });
});

// remplissage du formulaire de modification d'un joueur
// code en provenance de https://getbootstrap.com/docs/4.1/components/modal/#varying-modal-content
$('#formulaireJoueur').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var recipient = button.data('nom'); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this);
    if ('menu' !== recipient) {
        modal.find('.modal-title').text('Modifier ' + recipient);
        modal.find('.modal-body #nom').val(recipient);
        modal.find('.modal-body #datenaiss').val(button.data('naiss'));
        modal.find('.modal-body #idjoueur').val(button.data('id'));
        var sexe = button.data('sexe') - 1;
        modal.find('.modal-body #radios-' + sexe).prop("checked", true);
        modal.find('.modal-body form').attr('action', "index.php?uc=modifier&num=joueur");
    } else {
        modal.find('.modal-title').text('Nouveau Joueur');
        modal.find('.modal-body #nom').val('');
        modal.find('.modal-body #datenaiss').val('');
        modal.find('.modal-body #idjoueur').val('');
    }
});