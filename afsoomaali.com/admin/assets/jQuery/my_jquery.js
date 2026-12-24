$(document).ready(function() {
	$("#loginForm").on("submit", function(e) {
		e.preventDefault(); 
		$("#alert").html('');
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		var ROOT_PATH=window.ROOT_PATH;
		
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response) {
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						window.location.href = "index.php"; // Change to your pages
					}, 1500);
					} else {
					
					Lobibox.notify('warning', {
						position: 'top right',
						msg: 'Incorrect your Username or Password! Please check.. '
					});
				}
			},
			error: function() {
				Lobibox.notify('error', {
					position: 'top left',
					msg: 'Something went wrong. Please try again!'
				});
			}
		});
	});
	
	$("#add_user").submit(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		var npwd	=  	$("#password").val();
		var cnpwd	=	$("#cpassword").val();
		console.log(formData);
		if(npwd!=cnpwd) {
			Lobibox.notify('error', {
				position: 'top left',
				msg: 'Password miss matched..!'
			});
			return false;
		}
		
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response){
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('warning', {
						position: 'top right',
						msg: response.message
					});
				}
				
			}
		});
	});
	
	$('.delete_usr').click(function(){
		if(confirm('Are you sure you want to delete this user?')) {
            var id = $(this).data('id');
            var row = $('#row-' + id);
			console.log(row);
			
			var BASE_URL=window.BASE_URL;
            $.ajax({
				url: BASE_URL +"/components/case.php",
                type: 'POST',
                data: { action:'delete_usr',id: id },
				dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){ $(this).remove(); });
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
	});
	
	$('.get_info_for_update_user').click(function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: 'POST',
			data: { action:'get_usr_info',id: id },
			dataType: "json",
			success: function(response){
				if(response.status == 'success'){
					$('[name="updateid"]').val(response.message.id);
					$('[name="uname"]').val(response.message.name);
					$('[name="usrname"]').val(response.message.username);
					// $('[name="password"]').val(response.message.password);
					// $('[name="cpassword"]').val(response.message.password);
				}
			}
		});
	});
	
	$('#update_user').click(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		console.log(formData)
		var BASE_URL=window.BASE_URL;
		// $.ajax({
		// url: BASE_URL +"/components/case.php",
		// type: 'POST',
		// data: formData,
		// dataType: "json",
		// success: function(response){
		// if(response.status == 'success'){
		// console.log(response);
		// }
		// }
		// });
	});
	
	$("#add_corpus").on("submit", function(e) {
		e.preventDefault(); 
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response) {
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Successfully added..!'
					});
					setTimeout(function() {
						window.location.href = "index.php?url=corpora"; 
					}, 1500);
				} 
				if(response.status === "error") {
					alert(response.message)
				} 
			} 
		});
	});
	
	
	$(document).on('click', '.delete_corpus', function(){
		
        if(confirm('Are you sure you want to delete this record?')) {
			
            var id = $(this).data('id');
            var row = $('#row-' + id);
            var BASE_URL = window.BASE_URL;
			
            $.ajax({
                url: BASE_URL + "/components/case.php",
                type: 'POST',
                data: { action:'delete_corpus', id: id },
                dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){
                            $(this).remove();
						});
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
		
	});
	
	$('.active_deactive').click(function(){
		if(confirm('Are you sure you want to change status this record?')) {
            var id = $(this).data('ids');
			var row = $('[data-ids="'+id+'"]');
			// console.log(row);
			var BASE_URL=window.BASE_URL;
            $.ajax({
				url: BASE_URL +"/components/case.php",
                type: 'POST',
                data: { action:'status_change',id: id },
				dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
						(response.message=='deactive')? row.removeClass('pd-setting').addClass('ds-setting') : row.removeClass('ds-setting').addClass('pd-setting');
						(response.message=='deactive')? row.text('Deactive') : row.text('Active');
						
						(response.message=='deactive')? $('[data-id="'+response.id+'"].delete_usr').show():$('[data-id="'+response.id+'"].delete_usr').hide();
						
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
	});
	
	$("#uploadForm").submit(function(e){
		e.preventDefault();
		
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			success: function(response){
				Lobibox.notify('success', {
					position: 'top center',
					msg: 'Import successfully..!'
				});
				setTimeout(function() {
					location.reload(); 
				}, 1500);
			}
		});
	});
	
	
	$("#change_pwd_pic").on("submit", function(e) {
		e.preventDefault(); 
		var formData = new FormData(this);
		var npwd	=  	$("#npwd").val();
		var cnpwd	=	$("#cnpwd").val();
		
		if(npwd!=cnpwd) {
			Lobibox.notify('error', {
				position: 'top left',
				msg: 'Password miss matched..!'
			});
			return false;
		}
		
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json", 
			success: function(response) {
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Successfully updated..!'
					});
					setTimeout(function() {
						window.location.href = "index.php?url=users"; 
					}, 1500);
				} 
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top center',
						msg: response.message
					});
				} 
			} 
		});
	});
	
	$("#add_update_about").submit(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response){
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('warning', {
						position: 'top right',
						msg: response.message
					});
				}
				
			}
		});
	});
	
	
	$("#contact_us").submit(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response){
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('warning', {
						position: 'top right',
						msg: response.message
					});
				}
				
			}
		});
	});
	
	$("#change_logo").submit(function(e){
		e.preventDefault();
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json", 
			success: function(response){
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Change Logo successfully..!'
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top right',
						msg: response.message
					});
				}
				if(response.status === "warning") {
					Lobibox.notify('warning', {
						position: 'top left',
						msg: response.message
					});
				}
			}
		});
	});
	
	$("#change_favicon").submit(function(e){
		e.preventDefault();
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json", 
			success: function(response){
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Change favicon successfully..!'
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top right',
						msg: response.message
					});
				}
				if(response.status === "warning") {
					Lobibox.notify('warning', {
						position: 'top left',
						msg: response.message
					});
				}
			}
		});
	});
	
	
	$("#add_seo").submit(function(e){
		e.preventDefault();
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function(response){
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						window.location.href = "index.php?url=seo_list"; 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top right',
						msg: response.message
					});
				}
				if(response.status === "warning") {
					Lobibox.notify('warning', {
						position: 'top left',
						msg: response.message
					});
				}
				
			}
		});
	});
	
	$(document).on('click', '.delete_seo', function(){
		
        if(confirm('Are you sure you want to delete this record?')) {
			
            var id = $(this).data('id');
            var row = $('#row-' + id);
            var BASE_URL = window.BASE_URL;
			
            $.ajax({
                url: BASE_URL + "/components/case.php",
                type: 'POST',
                data: { action:'delete_seo', id: id },
                dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){
                            $(this).remove();
						});
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}		
	});
	
	$("#add_partner").submit(function(e){
		e.preventDefault();
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json", 
			success: function(response){
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Added Partner successfully..!'
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top right',
						msg: response.message
					});
				}
				if(response.status === "warning") {
					Lobibox.notify('warning', {
						position: 'top left',
						msg: response.message
					});
				}
			}
		});
	});
	
	$('.delete_partner').click(function(){
		if(confirm('Are you sure you want to delete this user?')) {
            var id = $(this).data('id');
            var row = $('#row-' + id);
			console.log(row);
			
			var BASE_URL=window.BASE_URL;
            $.ajax({
				url: BASE_URL +"/components/case.php",
                type: 'POST',
                data: { action:'delete_partner',id: id },
				dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){ $(this).remove(); });
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
	});
	
	
	$('.get_info_for_update_partner').click(function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: 'POST',
			data: { action:'get_perent_info',id: id },
			dataType: "json",
			success: function(response){
				if(response.status == 'success'){
					$('[name="updateid"]').val(response.message.id);
					$('#ccompany_name').val(response.message.title);
					$('#cpreviewImage').attr('src', 'assets/img/partners/' + response.message.id+".png");
					$('#cdescription').val(response.message.short_description);
					// $('#summernote3').summernote('code', response.message.short_description);
				}
			}
		});
	});
	
	$("#update_partner").submit(function(e){
		e.preventDefault();
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json", 
			success: function(response){
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: 'Added Partner successfully..!'
					});
					setTimeout(function() {
						location.reload(); 
					}, 1500);
				}
				if(response.status === "error") {
					Lobibox.notify('error', {
						position: 'top right',
						msg: response.message
					});
				}
				if(response.status === "warning") {
					Lobibox.notify('warning', {
						position: 'top left',
						msg: response.message
					});
				}
			}
		});
	});
	
	$('#toggleSwitch').on('change', function() {
		var BASE_URL=window.BASE_URL;
		let status = $(this).is(':checked') ? 'show' : 'hide';
		$('#statusText').text(status.charAt(0).toUpperCase() + status.slice(1));
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: 'POST',
			data: { show_hide: status,action:'show_hide_partner' }
		});
		
	});
	
	
	$("#add_blog").on("submit", function(e) {
		e.preventDefault(); 
		var formData = new FormData(this);
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: "json",
			success: function(response) {
				
				if(response.status === "success") {
					Lobibox.notify('success', {
						position: 'top center',
						msg: response.message
					});
					setTimeout(function() {
						window.location.href = "index.php?url=blog_list"; 
					}, 1500);
				} 
				if(response.status === "error") {
					alert(response.message)
				} 
			} 
		});
	});
	
	$('.delete_blog').click(function(){
		if(confirm('Are you sure you want to delete this user?')) {
            var id = $(this).data('id');
            var row = $('#row-' + id);
			console.log(row);
			
			var BASE_URL=window.BASE_URL;
            $.ajax({
				url: BASE_URL +"/components/case.php",
                type: 'POST',
                data: { action:'delete_blog',id: id },
				dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){ $(this).remove(); });
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
	});
	
	
	$('.get_info_email').click(function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var formData = $(this).serialize();
		var BASE_URL=window.BASE_URL;
		$.ajax({
			url: BASE_URL +"/components/case.php",
			type: 'POST',
			data: { action:'get_info_email',id: id },
			dataType: "json",
			success: function(response){
				if(response.status == 'success'){
					$('.email_username').html(response.message.name);
					$('#user_email').html(response.message.from_email);
					$('#email_number').html(response.message.phone);
					$('#email_body').html(response.message.description);
					$('#email_date').html(response.message.generated_at.split(" ")[0]);
				}
			}
		});
	});
	
	$('.delete_email').click(function(){
		if(confirm('Are you sure you want to delete this user?')) {
            var id = $(this).data('id');
            var row = $('#row-' + id);
			console.log(row);
			
			var BASE_URL=window.BASE_URL;
            $.ajax({
				url: BASE_URL +"/components/case.php",
                type: 'POST',
                data: {action:'delete_email',id: id },
				dataType: "json",
                success: function(response){
                    if(response.status == 'success'){
                        row.fadeOut(500, function(){ $(this).remove(); });
						} else {
                        alert('Error deleting record!');
					}
				}
			});
		}
	});
	
	
	
	$('.autosave').on('change', function() {
		var BASE_URL=window.BASE_URL;
		var page_name = $(this).data('page');
		var setupValue = $('input[name="setup"]:checked').val();
		var caseSensitive = $('#caseSensitive').is(':checked') ? 'show' : 'hide';
		var dataToSend = {
			page: page_name,
			setup: setupValue,
			action:'settings',
			caseSensitive: caseSensitive
		};
		// console.log('AJAX Data:', dataToSend); // for debug
		
		$.ajax({
			url: BASE_URL + "/components/case.php",
			type: 'POST',
			data: dataToSend,
			success: function(response) {
				console.log('Server Response:', response);
			},
			error: function(err) {
				console.error('AJAX Error:', err);
			}
		});
		
	});
	
});
