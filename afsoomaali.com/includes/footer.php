<style>
	footer .footer-btm .copyright-area p {
	margin: 0;
    font-size: 1rem;
    font-weight: 400;
    color: #ffffff;
    font-family: bold;
	}
</style>
	
<!---footer> 
	<div class="footer-btm">
		<div class="container">
			<div class="row border-ttop g-2">
				<div class="col-md-12 text-center">
					<div class="copyright-area">
						<p>@Copyright &copy; 2025 <a href="#">Afsoomaali</a>, All Right Reserved | Design & Developed By : <a href="https://www.jhweb.in" target="_blank">J H Web Solutions</a></p>
					</div>
				</div> 
			</div>
		</div>
	</div>
</footer-->

<script>

	function toggleAdv(e){
		e.preventDefault();
		const toggle = document.getElementById('advToggle');
		const sub    = document.getElementById('advSub');
		toggle.classList.toggle('open');
		sub.classList.toggle('open');
	}
	
	document.addEventListener('DOMContentLoaded', () => {
		const sub = document.getElementById('advSub');
		if(sub && sub.classList.contains('open')){
			document.getElementById('advToggle')?.classList.add('open');
		}
	});
</script>