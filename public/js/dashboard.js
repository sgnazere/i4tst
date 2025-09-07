document.addEventListener('DOMContentLoaded', function() {

    const API_URL = '../api/reports.php?type=kpi_summary';

    async function loadKpis() {
        try {
            const response = await fetch(API_URL);
            const result = await response.json();

            if (result.status === 'success') {
                const data = result.data;

                // Mettre à jour les KPIs
                const currencyOptions = { style: 'currency', currency: 'XOF' }; // XOF is the code for FCFA
                document.getElementById('kpi-total-recettes').textContent = data.total_recettes.toLocaleString('fr-FR', currencyOptions);
                document.getElementById('kpi-total-depenses').textContent = data.total_depenses.toLocaleString('fr-FR', currencyOptions);
                document.getElementById('kpi-benefice-net').textContent = data.benefice_net.toLocaleString('fr-FR', currencyOptions);
                document.getElementById('kpi-total-courses').textContent = data.total_courses.toLocaleString('fr-FR');

                // Mettre à jour la couleur de la carte de bénéfice net
                const beneficeCard = document.getElementById('kpi-benefice-net').closest('.card');
                if (data.benefice_net < 0) {
                    beneficeCard.classList.remove('bg-primary');
                    beneficeCard.classList.add('bg-danger');
                } else {
                     beneficeCard.classList.remove('bg-danger');
                    beneficeCard.classList.add('bg-primary');
                }

            } else {
                console.error('Erreur de l\'API:', result.message);
            }
        } catch (error) {
            console.error('Erreur de chargement des KPIs:', error);
        }
    }

    loadKpis();

});
