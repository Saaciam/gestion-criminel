/* Espace d'administration BSN — jQuery 3.7 */
$(function () {

    /* Confirmation avant toute suppression */
    $(document).on('submit', 'form[data-confirm]', function (e) {
        if (!window.confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    /* Aperçu immédiat d'une image choisie (photo prisonnier / agent / info) */
    $('input[type=file][data-apercu]').on('change', function () {
        const fichier = this.files[0];
        if (!fichier) return;
        if (!fichier.type.startsWith('image/')) {
            alert('Choisissez un fichier image (JPG, PNG, WEBP).');
            this.value = '';
            return;
        }
        const cible = $($(this).data('apercu'));
        const lecteur = new FileReader();
        lecteur.onload = (ev) => cible.attr('src', ev.target.result);
        lecteur.readAsDataURL(fichier);
    });

    /* Aperçu en direct du titre et de la date d'une information */
    $('#titre').on('input', function () {
        $('#apercu-titre').text($(this).val() || "Titre de l'info");
    });
    $('#date_information').on('change', function () {
        const [a, m, j] = ($(this).val() || '').split('-');
        $('#apercu-date').text(a ? `${j}/${m}/${a}` : '—');
    });

    /* Recherche AJAX des prisonniers (page Prison) */
    const $table = $('#table-prisonniers tbody');
    if ($table.length) {
        const echap = (v) => $('<div>').text(v ?? '').html();
        const dateFr = (d) => d ? d.split('-').reverse().join('/') : '—';
        const badges = { 1: 'text-bg-danger', 2: 'text-bg-success', 3: 'text-bg-secondary' };
        const modeleSupp = $('#modele-suppression').html();
        let minuteur = null;
        let requete = null;

        function rechercher() {
            if (requete) requete.abort();
            requete = $.ajax({
                url: 'recherche.php',
                data: { q: $('#recherche').val(), statut: $('#filtre-statut').val() },
                dataType: 'json'
            }).done(function (rep) {
                const lignes = rep.prisonniers.map(function (p) {
                    const nom = echap(p.prenom_prisonnier + ' ' + p.nom_prisonnier);
                    const supp = modeleSupp.replaceAll('__ID__', p.matricule_prisonnier).replaceAll('__NOM__', nom);
                    const photo = p.photo_prisonnier ? '../' + p.photo_prisonnier : '../assets/img/silhouette.svg';
                    return `<tr>
                        <td>${p.matricule_prisonnier}</td>
                        <td><img class="mini" src="${echap(photo)}" alt=""></td>
                        <td>${echap(p.nom_prisonnier)}</td>
                        <td>${echap(p.prenom_prisonnier)}</td>
                        <td>${dateFr(p.date_nais)}</td>
                        <td>${echap(p.nationalite)}</td>
                        <td>${p.taille} cm</td>
                        <td>${echap(p.profession)}</td>
                        <td>${echap(p.crimes || '—')}</td>
                        <td>${dateFr(p.date_entree)}</td>
                        <td><span class="badge ${badges[p.id_statut] || ''}">${echap(p.libelle_statut)}</span></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="index.php?page=prisonniers&amp;action=fiche&amp;id=${p.matricule_prisonnier}" title="Afficher / modifier"><i class="fa-regular fa-pen-to-square"></i></a>
                            ${supp}
                        </td></tr>`;
                });
                $table.html(lignes.join(''));
                $('#aucun-resultat').toggleClass('d-none', lignes.length > 0);
            }).fail(function (xhr, statut) {
                if (statut !== 'abort') {
                    console.error('Recherche impossible :', statut, xhr.status);
                }
            });
        }

        $('#recherche').on('input', function () {
            clearTimeout(minuteur);
            minuteur = setTimeout(rechercher, 250);
        });
        $('#filtre-statut').on('change', rechercher);
    }
});
