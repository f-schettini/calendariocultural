    <footer id="pattern_2" class="revealed">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <p><img src="<?php echo $basePath; ?>imgs/logo-260.png" width="160" height="34" alt="Calendario Cultural" id="logo"></p>
                    <p>Plataforma líder en la promoción y difusión de eventos culturales. Conectamos a las personas con la riqueza cultural de su región.</p>
                </div>
                <div class="col-md-4 col-sm-12">
                    <h3>Publicidad</h3>
                    <div >
                        
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <h3>Publicidad</h3>
                    <div >
                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div id="social_footer">
                        <ul>
                            <li><a href="#0"><i class="bi bi-instagram"></i></a></li>
                            <li><a href="#0"><i class="bi bi-facebook"></i></a></li>
                            <li><a href="#0"><i class="bi bi-twitter"></i></a></li>
                        </ul>
                        <p>© Calendario Cultural 2025</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $basePath; ?>assets/js/preloader-fix.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $basePath; ?>app.config.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $basePath; ?>assets/js/config.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $basePath; ?>admin/assets/js/calendariocultural-admin.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $basePath; ?>assets/js/api.js?v=<?php echo time(); ?>"></script>

    <script src="<?php echo $basePath; ?>assets/js/city-header.js?v=<?php echo time(); ?>"></script>
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <?php if (strpos($js, 'http') === 0): ?>
                <script src="<?php echo $js; ?>"></script>
            <?php else: ?>
                <script src="<?php echo $basePath . $js; ?>?v=<?php echo time(); ?>"></script>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>