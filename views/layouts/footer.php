<?php
/**
 * Footer padrão para todas as páginas
 */
?>
    </div> <!-- Fechando container do header -->
    
    <footer class="footer">
        <div class="container">
            <span class="text-muted">SGM - Sistema de Gestão © <?php echo date('Y'); ?></span>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para confirmar deleções
        document.querySelectorAll('.confirm-delete').forEach(button => {
            button.addEventListener('click', (e) => {
                if (!confirm('Tem certeza que deseja excluir este item?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>