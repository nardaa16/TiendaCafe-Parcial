<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tienda de Café</h3>
                <p>Los mejores granos de café directamente a tu mesa.</p>
                <p>Email: info@tiendacafe.com</p>
                <p>Teléfono: (123) 456-7890</p>
            </div>
            <div class="footer-section">
                <h3>Horario de Atención</h3>
                <p>Lunes a Viernes: 9:00 - 20:00</p>
                <p>Sábados: 10:00 - 18:00</p>
                <p>Domingos: Cerrado</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Tienda de Café. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<style>
footer {
    background-color: #2c1810;
    color: #f5f5f5;
    padding: 40px 0 20px;
    margin-top: 40px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-section {
    flex: 1;
    min-width: 200px;
    margin-bottom: 20px;
    padding: 0 15px;
}

.footer-section h3 {
    color: #d4a76a;
    margin-bottom: 15px;
    font-size: 18px;
}

.footer-section p, .footer-section a {
    color: #f5f5f5;
    line-height: 1.6;
    text-decoration: none;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 8px;
}

.footer-section a:hover {
    color: #d4a76a;
    text-decoration: underline;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #3d2b1e;
    font-size: 14px;
}

@media (max-width: 768px) {
    .footer-section {
        flex: 100%;
        text-align: center;
        margin-bottom: 30px;
    }
    
    .footer-section:last-child {
        margin-bottom: 0;
    }
}
</style>
