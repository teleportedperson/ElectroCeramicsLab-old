
<!--<img src="img/bottom_wall1.jpg" width="100%">-->
<footer style="background:#660000; color:#FFFF99;">
	
	
		<div class="container">
			<div class="row">
				<div class="col-lg-12" style="text-align:center;">
					
						<p>
							<span><a href="index.php" style="color:#FFFFFF;">Home</a> &nbsp;|&nbsp; <a href="http://webmail.iitk.ac.in" target="_blank" style="color:#FFFFFF;"> Webmail</a>  &nbsp;|&nbsp;  <a href="https://pkklib.iitk.ac.in/" style="color:#FFFFFF;" target="_blank">Library IITK</a> &nbsp;|&nbsp; <a href="https://newoag.iitk.ac.in/Tel/" style="color:#FFFFFF;" target="_blank">Directories IITK</a> &nbsp;|&nbsp; <a href="http://iitk.ac.in/mse" target="_blank" style="color:#FFFFFF;">MSE</a> &nbsp;|&nbsp; <a href="http://iitk.ac.in" target="_blank" style="color:#FFFFFF;">IIT Kanpur</a>  </span>
							 
                        </p>
	<a href="https://info.flagcounter.com/dcVv"><img src="https://s01.flagcounter.com/count2/dcVv/bg_660000/txt_FFFFFF/border_660000/columns_6/maxflags_12/viewers_0/labels_0/pageviews_1/flags_0/percent_0/" alt="Flag Counter" border="0"></a>
						<p style="margin:12px 0 0;">The website was updated in October 2026</p>
					
				</div>
			</div>
		
	</div>
	</footer>
</div>
<a href="#" class="scrollup"><i class="fa fa-angle-up active"></i></a>
<script src="js/jquery.min.js"></script>
<script src="js/modernizr.custom.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="plugins/flexslider/jquery.flexslider-min.js"></script> 
<script src="plugins/flexslider/flexslider.config.js?v=20261012h"></script>
<script src="js/jquery.appear.js"></script>
<script src="js/stellar.js"></script>
<script src="js/classie.js"></script>
<script src="js/uisearch.js"></script>
<script src="js/jquery.cubeportfolio.min.js"></script>
<script src="js/google-code-prettify/prettify.js"></script>
<script src="js/animate.js"></script>
<script src="js/custom.js"></script>
<?php
$html = ob_get_clean();
$html = preg_replace_callback(
    '/\bsrc=(["\'])(img\/[^"\']+)\1/i',
    function ($matches) {
        $src = $matches[2];
        if (strpos($src, '?v=') !== false) {
            return $matches[0];
        }
        $file = __DIR__ . '/' . $src;
        $version = is_file($file) ? filemtime($file) : 1;
        return 'src=' . $matches[1] . $src . '?v=' . $version . $matches[1];
    },
    $html
);
echo $html;
?>
</body>
</html>