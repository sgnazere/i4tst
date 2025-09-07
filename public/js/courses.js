document.addEventListener('DOMContentLoaded', function() {

    const coursesTableBody = document.getElementById('coursesTableBody');
    const courseForm = document.getElementById('courseForm');
    const chauffeurSelect = document.getElementById('chauffeurIdSelect');
    const vehiculeSelect = document.getElementById('vehiculeIdSelect');

    const API_COURSES_URL = '../api/courses.php';
    const API_CHAUFFEURS_URL = '../api/chauffeurs.php';
    const API_VEHICULES_URL = '../api/vehicules.php';

    // --- Fonctions de chargement des données ---

    // Charger la liste des courses
    async function loadCourses() {
        try {
            const response = await fetch(API_COURSES_URL);
            const result = await response.json();
            coursesTableBody.innerHTML = '';
            if (result.status === 'success' && result.data.length > 0) {
                result.data.forEach(course => {
                    const row = `<tr>
                        <td>${course.course_id}</td>
                        <td>${new Date(course.date_course).toLocaleString('fr-FR')}</td>
                        <td>${course.chauffeur_nom}</td>
                        <td>${course.immatriculation}</td>
                        <td>${course.distance_km}</td>
                        <td>${course.montant} €</td>
                        <td>${course.nombre_passagers}</td>
                        <td>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${course.course_id}">Supprimer</button>
                        </td>
                    </tr>`;
                    coursesTableBody.innerHTML += row;
                });
            } else {
                coursesTableBody.innerHTML = '<tr><td colspan="8" class="text-center">Aucune course trouvée.</td></tr>';
            }
        } catch (error) {
            console.error('Erreur chargement courses:', error);
        }
    }

    // Charger les chauffeurs dans le select
    async function loadChauffeursIntoSelect() {
        try {
            const response = await fetch(API_CHAUFFEURS_URL);
            const result = await response.json();
            if (result.status === 'success') {
                result.data.forEach(chauffeur => {
                    if (chauffeur.statut === 'actif') {
                        const option = `<option value="${chauffeur.chauffeur_id}">${chauffeur.prenom} ${chauffeur.nom}</option>`;
                        chauffeurSelect.innerHTML += option;
                    }
                });
            }
        } catch (error) {
            console.error('Erreur chargement chauffeurs:', error);
        }
    }

    // Charger les véhicules dans le select
    async function loadVehiclesIntoSelect() {
        try {
            const response = await fetch(API_VEHICULES_URL);
            const result = await response.json();
            if (result.status === 'success') {
                result.data.forEach(vehicule => {
                    if (vehicule.statut === 'actif') {
                        const option = `<option value="${vehicule.vehicule_id}">${vehicule.immatriculation} (${vehicule.marque} ${vehicule.modele})</option>`;
                        vehiculeSelect.innerHTML += option;
                    }
                });
            }
        } catch (error) {
            console.error('Erreur chargement vehicules:', error);
        }
    }

    // --- Exécution initiale ---

    // Charger toutes les données initiales en parallèle
    Promise.all([
        loadCourses(),
        loadChauffeursIntoSelect(),
        loadVehiclesIntoSelect()
    ]);

    // --- Gestionnaires d'événements ---

    // Soumission du formulaire
    courseForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(courseForm);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch(API_COURSES_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.status === 'success') {
                alert(result.message);
                courseForm.reset();
                loadCourses();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    });

    // Suppression d'une course
    coursesTableBody.addEventListener('click', async function(event) {
        if (event.target.classList.contains('delete-btn')) {
            const id = event.target.dataset.id;
            if (confirm('Êtes-vous sûr de vouloir supprimer cette course ?')) {
                try {
                    const response = await fetch(`${API_COURSES_URL}?id=${id}`, { method: 'DELETE' });
                    const result = await response.json();
                    if (result.status === 'success') {
                        alert(result.message);
                        loadCourses();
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
