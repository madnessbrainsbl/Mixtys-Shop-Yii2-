

function fixWidthHelper(e, ui) {
    ui.children().each(function() {
        $(this).width($(this).width());
    });
    return ui;
}

$(function(){
	if ($("#dropzone").length > 0) {
		
		var dropzone = new Dropzone("#dropzone", {
			addRemoveLinks: true,
			maxFiles: 20,
			dictRemoveFile: 'Удалить',
			success: function(file, response) {
				obj = JSON.parse(response);
				file.path = obj.path;
				
			},
			init: function() {
				let myDropzone = this;
				$("#dropzone").addClass('dropzone');
				$("#dropzone").sortable({
				    opacity: 0.7,
				    start: function (event, ui) {
					    $(this).attr('data-previndex', ui.item.index());
				    },
				    update: function(e, ui) {
				        var newIndex = ui.item.index();
				        var oldIndex = $(this).attr('data-previndex');
				        var product = $('#dropzone').attr('data-product');
				        $(this).removeAttr('data-previndex');
				        
				        $.ajax({
					        type: 'POST',
					        url: '/admin/products/a/image-sort',
					        data: "from=" + oldIndex + '&to=' + newIndex + '&product=' + product,
					        dataType: 'html'
					    });
				    }
				});
				
				$(".imageItem").each(function () {
					var id = $(this).data('id');
					var path = $(this).data('image');
					var thumb = $(this).data('thumb');
					let mockFile = { name: "file", size: 0, path: path, id: id};
				    let callback = null;
				    let crossOrigin = null;
				    let resizeThumbnail = false;
				    
				    myDropzone.displayExistingFile(mockFile, thumb, callback, crossOrigin, resizeThumbnail);
				});
			
			    let fileCountOnServer = 1;
			    myDropzone.options.maxFiles = myDropzone.options.maxFiles - fileCountOnServer;
			},
			removedfile: function (file) {
			    $.ajax({
			        type: 'POST',
			        url: '/admin/products/a/image-delete',
			        data: "file="+file.path,
			        dataType: 'html'
			    });
				var _ref;
				return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;        
			}
		});
	}
	
    var body = $('body');
    body.on('click', '.confirm-delete', function(){
        var button = $(this).addClass('disabled');
        var title = button.attr('title');

        if(confirm(title ? title+'?' : 'Confirm the deletion')){
            if(button.data('reload')){
                return true;
            }
            $.getJSON(button.attr('href'), function(response){
                button.removeClass('disabled');
                if(response.result === 'success'){
                    notify.success(response.message);
                    button.closest('tr').fadeOut(function(){
                        this.remove();
                    });
                } else {
                    alert(response.error);
                }
            });
        }
        return false;
    });

    body.on('click', '.move-up, .move-down', function(){
        var button = $(this).addClass('disabled');

        $.getJSON(button.attr('href'), function(response){
            button.removeClass('disabled');
            if(response.result === 'success' && response.swap_id){
                var current = button.closest('tr');
                var swap = $('tr[data-id=' + response.swap_id + ']', current.parent());

                if (swap.get(0)) {
                    if (button.hasClass('move-up')) {
                        swap.before(current);
                    } else {
                        swap.after(current);
                    }
                } else {
                    location.reload();
                }
            }
            else if(response.error){
                alert(response.error);
            }
        });

        return false;
    });
    
    // Lang select
    $("select[name=lang]").change(function(){
	    document.location=$(this).val();
    });
    
    // Sortable
    var csrfToken = $('meta[name="csrf-token"]').attr("content");
    
    if($(".sortable")[0]){
    $(".sortable tbody").sortable({
        revert: false,
        handle: ".handle",
        helper: fixWidthHelper,
        items: "> tr",
        forceHelperSize: true,
        opacity: 0.85,
        update: function(event, ui) {
            var data = $(this).sortable('toArray', {attribute: "data-id"});
            if (data && data.length > 1) {
                $.post({
                    url: $('.sortable').data('url'),
                    data: {order: data, _csrf: csrfToken},
                    success: function (json) {
                        if (json.error) {
                            swal("Error", "%(", "error");
                        }
                    }
                });
            }
        }
    }).disableSelection();
	}
	
	// Textarea autogrow
	autosize($('textarea'));
	
	// Date picker
	$('[data-toggle="datepicker"]').datepicker({
		autoPick: true,
		language: 'ru-RU',
		format: 'yyyy-mm-dd'
	});
	
	// File input change name
	$(document).on('change', ':file', function() {
	    var input = $(this),
	        numFiles = input.get(0).files ? input.get(0).files.length : 1,
	        label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
	    $(".custom-file-label",input.parent()).html(label);
	});
	
	// Redactor
	$(".redactor").each(function(){
    	var num=$(this).closest(".blocks_template").length;
    	
        if(num==0){    	
        	$(this).redactor({
	        		cleanSpaces: false,
	        		air: true,
            	"imageUpload":"/admin/redactor/upload?dir=pages",
            	"fileUpload":"/admin/redactor/upload?dir=pages",
            	"plugins":["fullscreen"],
            	"linebreaks": false,
            	"imageUploadErrorCallback":function(json){alert(json.error);},
            	"fileUploadErrorCallback":function(json){alert(json.error);},
            	"lang":"ru"
            });
        }
	});
	
	// Blocks
	var addIndex = -1;
	var prevId = "";
	$(document).on('click','.addmodal',function(){
		var id=$(this).closest(".block").prop('id');
		if(id!=undefined){
			prevId=id;
		}else{
			prevId="";	
		}
	});
	$(document).on('click','.addblock',function(){
		var html=$("#"+$(this).data('template')).clone();
		html = html.html().replace(/\[\]/g, '[' + addIndex + ']');
		html = html.replace(/newblock/g, 'block new');
		html = html.replace(/000/g, addIndex);
		addIndex--;
		if(prevId==""){
			$(html).prependTo('#'+$(this).data('area'));
		}else{
			$('#'+prevId).after(html);
		}
		
		$('.new .redactor').redactor({cleanSpaces: false, air: true,"imageUpload":"/admin/redactor/upload?dir=pages","fileUpload":"/admin/redactor/upload?dir=pages","plugins":["fullscreen"],"linebreaks":false,"imageUploadErrorCallback":function(json){alert(json.error);},"fileUploadErrorCallback":function(json){alert(json.error);},"lang":"ru"});
        $(".new").removeClass('new');
		
		$(".modal .close").click();
		
		return false;
	});
	
	$(document).on('click','.addsubblock',function(){
		var blockid=$(this).closest('.block').attr('id').split('_')[2];
		
		var html=$("#"+$(this).data('template')).clone();
		html = html.html().replace(/\[\]/g, '[' + addIndex + ']');
		html = html.replace(/newsubblock/g, 'subblock new');
		html = html.replace(/000/g, addIndex);
		html = html.replace(/999/g, blockid);
		addIndex--;

		$(this).parent().parent().parent().after(html);
		
		$('.new .redactor').redactor({cleanSpaces: false, air: true,"imageUpload":"/admin/redactor/upload?dir=pages","fileUpload":"/admin/redactor/upload?dir=pages","plugins":["fullscreen"],"linebreaks":false,"imageUploadErrorCallback":function(json){alert(json.error);},"fileUploadErrorCallback":function(json){alert(json.error);},"lang":"ru"});
    $(".new").removeClass('new');
		
		return false;
	});
	
	$(".subblocks").sortable({
			items: ".subblock2",
			placeholder: "subblock-placeholder",
			handle: ".sort_subblock"
		});
	$(document).on('click','.del_block',function(){
		$(this).closest('.block').remove();
		return false;
	});
	$(document).on('click','.del_subblock',function(){
		$(this).closest('.subblock').remove();
		return false;
	});
	$(document).on('click','.on_block',function(){
		var parent=$(this).closest('.block');
		$(parent).find(".hidden_input").val(0);
		$(parent).find(".on_block").hide();
		$(parent).find(".off_block").show();
		
		return false;
	});
	$(document).on('click','.off_block',function(){
		var parent=$(this).closest('.block');
		$(parent).find(".hidden_input").val(1);
		$(parent).find(".on_block").show();
		$(parent).find(".off_block").hide();
		
		return false;
	});
	
	$(document).on('click','.left-col .nav-link[href="#"]',function(){
		$(this).toggleClass('open');
	});
	
	$(document).on('click','.sort_block_mobile',function(){
		var blocks=$(this).closest('.blocks');
		var target=$(this).data('target');
		
		var blocksid=blocks.prop('id');
		
		$(".modal-body",$(target)).html('<div class="sort-blck" data-id="'+blocksid+'"></div>');
		
		var x = 0;
		$(".block", blocks).each(function(){
			var item = $(".block .mobile_num[value='"+x+"']", blocks).closest('.block');
			
			var html='';
			var text='';
			var image_path='';
			var icon='<i class="fa fa-'+$(item).data('icon')+'"></i>';
			var id=$(item).prop('id');
			
			var val=$(item).find("input[type=text]").val();
			if(val!=undefined){
				val=val.substr(0, 100);
				text='<div class="text">'+val+'</div>';
			}
			if(val==undefined){
				var val=$(item).find("textarea").val();
				if(val!=undefined){
					val=val.substr(0, 100);
					text='<div class="text">'+val+'</div>';
				}
			}
			
			var image=$(item).find("img:first").prop('src');
			if(image!=undefined){
				image_path=' style="background-image:url('+image+')"';
				icon='';
			}
			
			html='<div class="blck" data-id='+id+'><div class="image"'+image_path+'>'+icon+'</div><div class="text-c"><div class="title">'+$(item).data('title')+'</div>'+text+'</div></div>';
			$(".sort-blck", $(target)).append(html);
			
			x++;
		});		
		
		$(".sort-blck").sortable({
			placeholder: "sortable-placeholder"
		});
	});
	
	$(document).on('click','.sort_block',function(){
		var blocks=$(this).closest('.blocks');
		var target=$(this).data('target');
		
		var blocksid=blocks.prop('id');
		
		$(".modal-body",$(target)).html('<div class="sort-blck" data-id="'+blocksid+'"></div>');
				
		$(".block", blocks).each(function(){
			var html='';
			var text='';
			var image_path='';
			var icon='<i class="fa fa-'+$(this).data('icon')+'"></i>';
			var id=$(this).prop('id');
			
			var val=$(this).find("input[type=text]").val();
			if(val!=undefined){
				val=val.substr(0, 100);
				text='<div class="text">'+val+'</div>';
			}
			if(val==undefined){
				var val=$(this).find("textarea").val();
				if(val!=undefined){
					val=val.substr(0, 100);
					text='<div class="text">'+val+'</div>';
				}
			}
			
			var image=$(this).find("img:first").prop('src');
			if(image!=undefined){
				image_path=' style="background-image:url('+image+')"';
				icon='';
			}
			
			html='<div class="blck" data-id='+id+'><div class="image"'+image_path+'>'+icon+'</div><div class="text-c"><div class="title">'+$(this).data('title')+'</div>'+text+'</div></div>';
			$(".sort-blck", $(target)).append(html);
		});
		
		
		$(".sort-blck").sortable({
			placeholder: "sortable-placeholder"
		});
	});
	
	$(document).on('click', '.save-sort', function(){
		var parent=$(this).closest('.modal.show')
		var list=$(".sort-blck",parent);
		var blockid=list.data('id');
		
		var x=0;
		$(".blck",list).each(function(){
			var id=$(this).data('id')
			$("#"+blockid+" .block:eq("+x+")").before($("#"+id));
			
			x++;
		});
		
		$(".modal .close").click();
		
		return false;
	});
	
	$(document).on('click', '.save-sort-mobile', function(){
		var parent=$(this).closest('.modal.show')
		var list=$(".sort-blck",parent);
		var blockid=list.data('id');
		
		var x=0;
		$(".blck",list).each(function(){
			var id=$(this).data('id')
			$("#"+id+" .mobile_num").val(x);
			console.log(x+' '+blockid);
			x++;
		});
		
		$(".modal .close").click();
		
		return false;
	});
	
    $(document).bind('keydown', function (e) {
        if(e.ctrlKey && e.which === 83){ // Check for the Ctrl key being pressed, and if the key = [S] (83)
            $('.model-form').submit();
            e.preventDefault();
            return false;
        }
    });

    window.notify = new Notify();
});

var Notify = function() {
    var div = $('<div id="notify-alert"></div>').appendTo('body');
    var queue = [];
    var _this = this;

    this.success = function(text)
    {
        queue.push({type : 'success', text: text, icon: 'ok-sign'});
        _this.proceedQueue();
    }
    this.error = function(text)
    {
        queue.push({type : 'danger', text: text, icon: 'info-sign'});
        _this.proceedQueue();
    }

    this.proceedQueue = function()
    {
        if(queue.length > 0 && !div.is(":visible"))
        {
            div.removeClass().addClass('alert alert-' + queue[0].type).html('<span class="glyphicon glyphicon-' + queue[0].icon + '"></span> ' + queue[0].text);
            div.fadeToggle();

            setTimeout(function(){
                queue.splice(0,1);
                div.fadeToggle(function(){ _this.proceedQueue();});
            }, 3000);
        }
    }
};
