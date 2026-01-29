
document.addEventListener('DOMContentLoaded', function() {

    const buttons = document.querySelectorAll('.tab-btn');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {

            buttons.forEach(b => {
                b.classList.remove('bg-red-600', 'text-white');
                b.classList.add('bg-white', 'text-gray-600');
            });

            btn.classList.remove('bg-white', 'text-gray-600');
            btn.classList.add('bg-red-600', 'text-white');
        });
    });
});
