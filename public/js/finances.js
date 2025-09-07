document.addEventListener('DOMContentLoaded', function() {

    const financesTableBody = document.getElementById('financesTableBody');
    const financeForm = document.getElementById('financeForm');
    const chauffeurSelect = document.getElementById('chauffeurIdSelect');
    const vehiculeSelect = document.getElementById('vehiculeIdSelect');

    const API_FINANCES_URL = '../api/finances.php';
    const API_CHAUFFEURS_URL = '../api/chauffeurs.php';
    const API_VEHICULES_URL = '../api/vehicules.php';

    // --- Fonctions de chargement ---

    async function loadFinances() {
        try {
            const response = await fetch(API_FINANCES_URL);
            const result = await response.json();
            financesTableBody.innerHTML = '';
            if (result.status === 'success' && result.data.length > 0) {
                result.data.forEach(item => {
                    const montantClass = item.type === 'recette' ? 'text-success' : 'text-danger';
                    const formattedMontant = parseFloat(item.montant).toLocaleString('fr-FR', { minimumFractionDigits: 2 }) + ' FCFA';
                    const row = `<tr>
                        <td>${item.finance_id}</td>
                        <td>${new Date(item.date_operation).toLocaleDateString('fr-FR')}</td>
                        <td><span class="badge bg-${item.type === 'recette' ? 'success' : 'danger'}">${item.type}</span></td>
                        <td>${item.categorie}</td>
                        <td class="${montantClass} fw-bold">${formattedMontant}</td>
                        <td>${item.description || ''}</td>
                        <td>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${item.finance_id}">Supprimer</button>
                        </td>
                    </tr>`;
                    financesTableBody.innerHTML += row;
                });
            } else {
                financesTableBody.innerHTML = '<tr><td colspan="7" class="text-center">Aucune transaction trouvée.</td></tr>';
            }
        } catch (error) {
            console.error('Erreur chargement finances:', error);
        }
    }

    async function loadChauffeursIntoSelect() {
        try {
            const response = await fetch(API_CHAUFFEURS_URL);
            const result = await response.json();
            if (result.status === 'success') {
                result.data.forEach(chauffeur => {
                    const option = `<option value="${chauffeur.chauffeur_id}">${chauffeur.prenom} ${chauffeur.nom}</option>`;
                    chauffeurSelect.innerHTML += option;
                });
            }
        } catch (error) {
            console.error('Erreur chargement chauffeurs:', error);
        }
    }

    async function loadVehiclesIntoSelect() {
        try {
            const response = await fetch(API_VEHICULES_URL);
            const result = await response.json();
            if (result.status === 'success') {
                result.data.forEach(vehicule => {
                    const option = `<option value="${vehicule.vehicule_id}">${vehicule.immatriculation}</option>`;
                    vehiculeSelect.innerHTML += option;
                });
            }
        } catch (error) {
            console.error('Erreur chargement vehicules:', error);
        }
    }

    // --- Exécution initiale ---
    Promise.all([
        loadFinances(),
        loadChauffeursIntoSelect(),
        loadVehiclesIntoSelect()
    ]);

    // --- Gestionnaires d'événements ---

    financeForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(financeForm);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch(API_FINANCES_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.status === 'success') {
                alert(result.message);
                financeForm.reset();
                loadFinances();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    });

    financesTableBody.addEventListener('click', async function(event) {
        if (event.target.classList.contains('delete-btn')) {
            const id = event.target.dataset.id;
            if (confirm('Êtes-vous sûr de vouloir supprimer cette transaction ?')) {
                try {
                    const response = await fetch(`${API_FINANCES_URL}?id=${id}`, { method: 'DELETE' });
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert(result.message);
                        loadFinances();
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    alert('Erreur: ' + error.message);
                }
            }
        }
    });
});
