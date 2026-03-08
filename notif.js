 document.addEventListener('DOMContentLoaded', function () {
                    const popup = document.getElementById('popupNotif');
                    popup.classList.add('show');

                    setTimeout(() => {
                        popup.classList.remove('show');
                    }, 3000);

                    window.history.replaceState({}, document.title, window.location.pathname);
                });