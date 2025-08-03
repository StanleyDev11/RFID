document.addEventListener('DOMContentLoaded', function () {
    const userProfile = document.querySelector('.user-profile');
    const dropdownMenu = document.querySelector('.dropdown-menu');

    if (userProfile && dropdownMenu) {
        userProfile.addEventListener('click', function(event) {
            dropdownMenu.classList.toggle('show');
            event.stopPropagation();
        });

        document.addEventListener('click', function(event) {
            if (!userProfile.contains(event.target)) {
                dropdownMenu.classList.remove('show');
            }
        });
    }
});