document.addEventListener('DOMContentLoaded', function() {

    const chauffeursTableBody = document.getElementById('chauffeursTableBody');
    const chauffeurForm = document.getElementById('chauffeurForm');
    const cancelBtn = document.getElementById('cancelBtn');

    const API_URL = '../api/chauffeurs.php';

    // Fonction pour charger et afficher les chauffeurs
    async function loadChauffeurs() {
        try {
            const response = await fetch(API_URL);
            if (!response.ok) {
                throw new Error('La réponse du réseau n\'était pas valide');
            }
            const result = await response.json();

            chauffeursTableBody.innerHTML = ''; // Vider le tableau avant de le remplir

            if (result.status === 'success') {
                if (result.data.length > 0) {
                    result.data.forEach(chauffeur => {
                        const row = `<tr>
                            <td>${chauffeur.chauffeur_id}</td>
                            <td>${chauffeur.nom}</td>
                            <td>${chauffeur.prenom}</td>
                            <td>${chauffeur.telephone}</td>
                            <td>${chauffeur.numero_permis}</td>
                            <td><span class="badge bg-${chauffeur.statut === 'actif' ? 'success' : 'secondary'}">${chauffeur.statut}</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${chauffeur.chauffeur_id}">Modifier</button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${chauffeur.chauffeur_id}">Supprimer</button>
                            </td>
                        </tr>`;
                        chauffeursTableBody.innerHTML += row;
                    });
                } else {
                    chauffeursTableBody.innerHTML = '<tr><td colspan="7" class="text-center">Aucun chauffeur trouvé.</td></tr>';
                }
            } else {
                throw new Error(result.message || 'Erreur lors de la récupération des données');
            }
        } catch (error) {
            console.error('Erreur:', error);
            chauffeursTableBody.innerHTML = `<tr><td colspan="7" class="text-center">Erreur lors du chargement des données.</td></tr>`;
        }
    }

    // Charger les chauffeurs au chargement de la page
    loadChauffeurs();

    // --- Fonctions ---

    // Réinitialiser le formulaire
    function resetForm() {
        chauffeurForm.reset();
        document.getElementById('chauffeurId').value = '';
        cancelBtn.style.display = 'none';
    }

    // Gérer la soumission du formulaire (Création ET Mise à jour)
    chauffeurForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        const formData = new FormData(chauffeurForm);
        const data = Object.fromEntries(formData.entries());

        // Assurez-vous que l'ID est un entier si présent, sinon ne l'envoyez pas
        if (data.chauffeur_id) {
            data.chauffeur_id = parseInt(data.chauffeur_id, 10);
        } else {
            delete data.chauffeur_id;
        }

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.status === 'success') {
                alert(result.message);
                resetForm();
                loadChauffeurs();
            } else {
                throw new Error(result.message || 'Erreur lors de l\'enregistrement.');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert(error.message);
        }
    });

    // Gérer les clics sur les boutons Modifier et Supprimer (délégation d'événements)
    chauffeursTableBody.addEventListener('click', async function(event) {
        const target = event.target;
        const id = target.dataset.id;

        if (target.classList.contains('edit-btn')) {
            // Modifier un chauffeur
            try {
                const response = await fetch(`${API_URL}?id=${id}`);
                const result = await response.json();
                if (result.status === 'success' && result.data) {
                    const chauffeur = result.data;
                    // Remplir le formulaire
                    document.getElementById('chauffeurId').value = chauffeur.chauffeur_id;
                    document.getElementById('nom').value = chauffeur.nom;
                    document.getElementById('prenom').value = chauffeur.prenom;
                    document.getElementById('telephone').value = chauffeur.telephone;
                    document.getElementById('numero_permis').value = chauffeur.numero_permis;
                    document.getElementById('date_embauche').value = chauffeur.date_embauche;
                    document.getElementById('statut').value = chauffeur.statut;
                    document.getElementById('adresse').value = chauffeur.adresse;

                    cancelBtn.style.display = 'inline-block';
                    window.scrollTo(0, 0); // Remonter en haut de la page pour voir le formulaire
                } else {
                    throw new Error(result.message || 'Chauffeur non trouvé.');
                }
            } catch (error) {
                alert(error.message);
            }
        }

        if (target.classList.contains('delete-btn')) {
            // Supprimer un chauffeur
            if (confirm('Êtes-vous sûr de vouloir supprimer ce chauffeur ?')) {
                try {
                    const response = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert(result.message);
                        loadChauffeurs();
                    } else {
                        throw new Error(result.message || 'Erreur lors de la suppression.');
                    }
                } catch (error) {
                    alert(error.message);
                }
            }
        }
    });

    // Gérer le bouton Annuler
    cancelBtn.addEventListener('click', resetForm);
});
