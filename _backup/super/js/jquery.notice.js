/* jQuery Notice Plugin
 * 
 * This plug-in allows you to show a little notice box.
 * 
 * @author: Vincent Composieux
 * @homepage: http://vincent.composieux.fr
 * @date 20/06/2010
 */

(function($) {
	$.notice = {
		show: function(message) {
			/** Configuration */
			var top = 5;
			var left = 15;
			var fadeoutDuration = 1000;
			
			/** Launch the notification */
			//$('html, body').animate({scrollTop:0});
			$('<div></div>').attr('id', 'notice').css('left', (50-left)+'%').css('top', '0px').css('position','fixed').slideDown('fast').appendTo('body').text(message);
			
			/** Switch off the notification */
			setTimeout(function() {$('#notice').animate({ opacity: 0, top: '-20px' }, fadeoutDuration);}, 2000);
			setTimeout(function() {$('#notice').remove();}, 3000);
		}
	}
	
	jQnotice = function(message) { $.notice.show(message); };
})(jQuery);