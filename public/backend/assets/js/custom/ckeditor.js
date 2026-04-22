$(document).ready(function () {
    $('.select2').select2();
    $('#thumbnail').filemanager('image');
    $('#lfm').filemanager('image');
    $('#lfm_cover').filemanager('image');
    var route_prefix = "/filemanager";
        $('textarea[name=description]').ckeditor({
          height: 300,
          filebrowserImageBrowseUrl: route_prefix + '?type=Images',
          filebrowserImageUploadUrl: route_prefix + '/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: route_prefix + '?type=Files',
          filebrowserUploadUrl: route_prefix + '/upload?type=Files&_token={{csrf_token()}}',
            extraAllowedContent: 'a[rel]',
             extraPlugins: 'embed,autoembed,uicolor,colorbutton,colordialog,font,format,justify,image2,uploadimage',
            autoEmbed_widget:'customEmbed',
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
            ImageResize:true,
            allowedContent:true
        });
        $('textarea[name=introduction]').ckeditor({
          height: 300,
          filebrowserImageBrowseUrl: route_prefix + '?type=Images',
          filebrowserImageUploadUrl: route_prefix + '/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: route_prefix + '?type=Files',
          filebrowserUploadUrl: route_prefix + '/upload?type=Files&_token={{csrf_token()}}',
            extraAllowedContent: 'a[rel]',
             extraPlugins: 'embed,autoembed,uicolor,colorbutton,colordialog,font,format,justify,image2,uploadimage',
            autoEmbed_widget:'customEmbed',
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
            ImageResize:true,
            allowedContent:true
        });
        $('textarea[name=footer_intro]').ckeditor({
          height: 300,
          filebrowserImageBrowseUrl: route_prefix + '?type=Images',
          filebrowserImageUploadUrl: route_prefix + '/upload?type=Images&_token={{csrf_token()}}',
          filebrowserBrowseUrl: route_prefix + '?type=Files',
          filebrowserUploadUrl: route_prefix + '/upload?type=Files&_token={{csrf_token()}}',
            extraAllowedContent: 'a[rel]',
             extraPlugins: 'embed,autoembed,uicolor,colorbutton,colordialog,font,format,justify,image2,uploadimage',
            autoEmbed_widget:'customEmbed',
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
            ImageResize:true,
            allowedContent:true
        });

        $('#name, #title, #warehouse_name, #branch_name, #brand_name, #category_name, #sub_category_name').keyup(function() {
           var Text = $(this).val();
            Text = Text.toLowerCase();
                var regExp = /\s+/g;
                Text = Text.replace(regExp, '-');
          $("#slug").val(Text);
  });


  // SEO Analysis
  $('#keyword, #title, #meta_description').on('input', function() {
        var focusKeyword = $('#keyword').val();
        var seoTitle = $('#title').val();
        var metaDescription = $('#meta_description').val();

        var analysis = '';
        if (focusKeyword && seoTitle && metaDescription) {
            if (seoTitle.includes(focusKeyword)) {
                analysis += '<p>✅ Focus keyword appears in the SEO title.</p>';
            } else {
                analysis += '<p>❌ Focus keyword does not appear in the SEO title.</p>';
            }

            if (metaDescription.includes(focusKeyword)) {
                analysis += '<p>✅ Focus keyword appears in the meta description.</p>';
            } else {
                analysis += '<p>❌ Focus keyword does not appear in the meta description.</p>';
            }

            if (metaDescription.length <= 160) {
                analysis += '<p>✅ Meta description length is optimal.</p>';
            } else {
                analysis += '<p>❌ Meta description is too long. Keep it under 160 characters.</p>';
            }
        } else {
            analysis = '<p>Please fill in all SEO fields to analyze.</p>';
        }

        $('#seo_analysis').html(analysis);
    });

});
