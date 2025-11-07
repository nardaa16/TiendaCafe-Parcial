
//  Seleccionar un elemento con JavaScript y modificarlo
// Modificamos el título principal cuando carga la página
window.addEventListener('DOMContentLoaded', function() {
    // Seleccionamos el h1 del header
    const titulo = document.querySelector('header h1');
    
    if (titulo) {
        // Guardamos el texto original
        const textoOriginal = titulo.textContent;
        
        // Modificamos el contenido
        titulo.textContent = '☕ ' + textoOriginal + ' ☕';
        titulo.style.color = '#d4844a';
        titulo.style.textShadow = '2px 2px 4px rgba(0,0,0,0.5)';
        
        console.log('Ejercicio 1 completado: Título modificado');
    }
});

//  Agrega un botón que al clickear cambie el contenido del elemento y el color
document.addEventListener('DOMContentLoaded', function() {
    // Seleccionamos la primera sección (hero)
    const heroSection = document.querySelector('main section:first-child');
    
    if (heroSection) {
        // Creamos el botón
        const botonCambiar = document.createElement('button');
        botonCambiar.textContent = '🎨 Cambiar Estilo';
        botonCambiar.style.cssText = `
            background-color: #fff;
            color: #2c1810;
            padding: 12px 25px;
            border: 3px solid #d4844a;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1em;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
        `;
        
        // Efecto hover
        botonCambiar.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#d4844a';
            this.style.color = 'white';
            this.style.transform = 'scale(1.05)';
        });
        
        botonCambiar.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '#fff';
            this.style.color = '#2c1810';
            this.style.transform = 'scale(1)';
        });
        
        // Seleccionamos el div dentro del hero
        const heroDiv = heroSection.querySelector('div');
        
        // Variable para controlar el estado
        let estadoOriginal = true;
        
        // Guardamos los textos originales
        const h2Elements = heroDiv.querySelectorAll('h2');
        const pElements = heroDiv.querySelectorAll('p');
        const textoOriginalH2_1 = h2Elements[0].textContent;
        const textoOriginalH2_2 = h2Elements[1].textContent;
        const textoOriginalP1 = pElements[0].textContent;
        const textoOriginalP2 = pElements[1].textContent;
        
        // Evento click del botón
        botonCambiar.addEventListener('click', function() {
            if (estadoOriginal) {
                // CAMBIAR: Nuevo contenido y colores
                h2Elements[0].textContent = '¡NUEVO SABOR!';
                h2Elements[0].style.color = '#4CAF50';
                
                h2Elements[1].textContent = 'EXPERIENCIA ÚNICA';
                h2Elements[1].style.color = '#FF5722';
                
                pElements[0].textContent = 'Descubre nuestra nueva línea premium';
                pElements[0].style.color = '#FFC107';
                
                pElements[1].textContent = 'Café de especialidad seleccionado para ti';
                pElements[1].style.color = '#FFC107';
                
                // Cambiar fondo del hero
                heroSection.style.backgroundColor = 'rgba(76, 175, 80, 0.3)';
                
                botonCambiar.textContent = '🔄 Restaurar Original';
                
                console.log('✅ Ejercicio 2: Contenido y colores cambiados');
            } else {
                // RESTAURAR: Contenido y colores originales
                h2Elements[0].textContent = textoOriginalH2_1;
                h2Elements[0].style.color = '';
                
                h2Elements[1].textContent = textoOriginalH2_2;
                h2Elements[1].style.color = '';
                
                pElements[0].textContent = textoOriginalP1;
                pElements[0].style.color = '';
                
                pElements[1].textContent = textoOriginalP2;
                pElements[1].style.color = '';
                
                heroSection.style.backgroundColor = '';
                
                botonCambiar.textContent = '🎨 Cambiar Estilo';
                
                console.log('✅ Ejercicio 2: Restaurado al original');
            }
            
            estadoOriginal = !estadoOriginal;
        });
        
        // Agregar el botón al hero
        heroDiv.appendChild(botonCambiar);
    }
});