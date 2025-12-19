// /Users/user/Downloads/website/script.js

const showLogin = document.querySelector('.show-login');
const showLoginIcon = document.querySelector('.show-login i');

if (showLogin || showLoginIcon) {
    document.addEventListener('click', (event) => {
        const dropdown = document.querySelector('.login-dropdown');
        if(event.target == showLogin || event.target == showLoginIcon) {
            event.preventDefault();
            dropdown.classList.toggle('active');
        } else {
            dropdown.classList.remove('active');
        }
        
    })
}