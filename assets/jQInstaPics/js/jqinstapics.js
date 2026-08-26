/*
 * jQInstaPics
 * Created by: Abid Din - http://craftedpixelz.co.uk
 * Version: 1.0
 * Copyright: Crafted Pixelz
 * License: MIT license
 * Updated: 26th April 2013
*/
 
(function ($) {
    $.fn.jqinstapics = function (options) {

        // Defaults
        var defaults = {
            "user_id": null,
            "access_token": null,
            "count": 10
        };                      

        var o = $.extend(defaults, options);

        return this.each(function () {
        
          // Vars
          var elem = $(this),
              url = "https://api.instagram.com/v1/users/" + o.user_id + "/media/recent?access_token=" + o.access_token + "&count=" + o.count + "&callback=?";
           	
            // Get the images	
            $.getJSON(url, function(data){
                $.each(data.data, function (i, val) {
					var cont=$("<div/>",{"class":"col-sm-4 col-md-3 col-lg-2 "}).appendTo(elem),
					 	a = $("<a/>", {"href": val.link, "target": "_blank"}).appendTo(cont),
                        img = $("<img/>", {"src": val.images.low_resolution.url,"class":"IG_image_post"}).appendTo(a),
						div = $("<div/>",{"class":"IG_profile_container"}).appendTo(a),
						profile = $("<img/>", {"src": val.caption.from.profile_picture,"class":"IG_profile_pic"}).appendTo(div),
						span = $("<span/>",{"text":val.caption.from.username,"class":"IG_username"}).appendTo(div);
						p = $("<p/>",{"text": val.caption.text}).appendTo(cont);
                });
            });
            
            if(o.user_id == null || o.access_token == null){
              elem.append("<li>Please specify a User ID and Access Token, as outlined in the docs.</li>");
            }

        });
    };
})(jQuery);