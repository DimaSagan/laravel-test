document.addEventListener('DOMContentLoaded', () => {
    
    document.getElementById('menu-button').addEventListener('click', () => {
        console.log('menu open')
        toggleNavigation()
    })

})

function toggleNavigation() {
    const navigation = document.querySelector('.nav-header')
    navigation.classList.toggle('menu-open')
}