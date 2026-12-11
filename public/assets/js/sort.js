document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.js-sortable').forEach(table => {

        const headers = table.querySelectorAll('thead th');

        headers.forEach((header, index) => {

            // Rendre la colonne cliquable
            header.style.cursor = 'pointer';

            header.addEventListener('click', () => {

                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));

                // Déterminer le sens du tri
                const ascending = header.dataset.order !== 'asc';

                // Réinitialiser le sens des autres colonnes
                headers.forEach(th => {
                    if (th !== header) {
                        delete th.dataset.order;
                    }
                });

                header.dataset.order = ascending ? 'asc' : 'desc';

                // Récupérer le type de données
                const type = header.dataset.type || 'text';

                // Trier les lignes
                rows.sort((a, b) => {

                    let A = a.cells[index]?.textContent.trim() ?? '';
                    let B = b.cells[index]?.textContent.trim() ?? '';

                    let result = 0;

                    if (type === 'number') {
                        result = Number(A) - Number(B);

                    } else if (type === 'date') {
                        result = new Date(A) - new Date(B);

                    } else {
                        result = A.localeCompare(B, 'fr', {
                            sensitivity: 'base'
                        });
                    }

                    return ascending ? result : -result;
                });

                // Réafficher les lignes triées
                rows.forEach(row => tbody.appendChild(row));

            });

        });

    });

});