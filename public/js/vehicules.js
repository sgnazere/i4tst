document.addEventListener('DOMContentLoaded', function() {

    const vehiculesTableBody = document.getElementById('vehiculesTableBody');
    const vehiculeForm = document.getElementById('vehiculeForm');
    const cancelBtn = document.getElementById('cancelBtn');

    const API_URL = '../api/vehicules.php';

    // Fonction pour charger et afficher les véhicules
    async function loadVehicules() {
        try {
            const response = await fetch(API_URL);
            const result = await response.json();

            vehiculesTableBody.innerHTML = '';

            if (result.status === 'success') {
                if (result.data.length > 0) {
                    result.data.forEach(vehicule => {
                        const row = `<tr>
                            <td>${vehicule.vehicule_id}</td>
                            <td>${vehicule.immatriculation}</td>
                            <td>${vehicule.marque}</td>
                            <td>${vehicule.modele}</td>
                            <td>${vehicule.annee}</td>
                            <td>${vehicule.kilometrage}</td>
                            <td><span class="badge bg-${getStatutClass(vehicule.statut)}">${vehicule.statut.replace('_', ' ')}</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${vehicule.vehicule_id}">Modifier</button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${vehicule.vehicule_id}">Supprimer</button>
                            </td>
                        </tr>`;
                        vehiculesTableBody.innerHTML += row;
                    });
                } else {
                    vehiculesTableBody.innerHTML = '<tr><td colspan="8" class="text-center">Aucun véhicule trouvé.</td></tr>';
                }
            } else {
                throw new Error(result.message || 'Erreur lors de la récupération des données');
            }
        } catch (error) {
            console.error('Erreur:', error);
            vehiculesTableBody.innerHTML = `<tr><td colspan="8" class="text-center">Erreur lors du chargement des données.</td></tr>`;
        }
    }

    function getStatutClass(statut) {
        switch (statut) {
            case 'actif': return 'success';
            case 'en_maintenance': return 'info';
            case 'hors_service': return 'danger';
            default: return 'secondary';
        }
    }

    // Charger les véhicules au chargement de la page
    loadVehicules();

    function resetForm() {
        vehiculeForm.reset();
        document.getElementById('vehiculeId').value = '';
        cancelBtn.style.display = 'none';
    }

    vehiculeForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(vehiculeForm);
        const data = Object.fromEntries(formData.entries());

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
                loadVehicules();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    });

    vehiculesTableBody.addEventListener('click', async function(event) {
        const target = event.target;
        const id = target.dataset.id;

        if (target.classList.contains('edit-btn')) {
            try {
                const response = await fetch(`${API_URL}?id=${id}`);
                const result = await response.json();
                if (result.status === 'success' && result.data) {
                    const v = result.data;
                    document.getElementById('vehiculeId').value = v.vehicule_id;
                    document.getElementById('immatriculation').value = v.immatriculation;
                    document.getElementById('marque').value = v.marque;
                    document.getElementById('modele').value = v.modele;
                    document.getElementById('annee').value = v.annee;
                    document.getElementById('kilometrage').value = v.kilometrage;
                    document.getElementById('statut').value = v.statut;
                    cancelBtn.style.display = 'inline-block';
                    window.scrollTo(0, 0);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        if (target.classList.contains('delete-btn')) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) {
                try {
                    const response = await fetch(`${API_URL}?id=${id}`, { method: 'DELETE' });
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert(result.message);
                        loadVehicules();
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    alert('Erreur: ' + error.message);
                }
            }
        }
    });

    cancelBtn.addEventListener('click', resetForm);
});
