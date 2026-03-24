<?php
class Readmeonline_API {
	
	public $Deactivate;
	public $Activate;
	
	public function __construct() {
		$this->add_action();
	}
	
	public function add_action() {
		
		add_filter(
			'_readmeonlineUrl',
			function($link) {
				//return RMOPATH.'/ajax/generate.php';
			}
		);
		
		if(empty($GLOBALS['admin_page_hooks']['readmeonline'])):
			add_action(
				'admin_menu',
				function(){
					add_menu_page(
						'readmeonline',
						'Readmeonline',
						'administrator',
						sanitize_key('readmeonline'),
						function() {						
							//include RMOPATH.'/pages/readmeonline.php';
						},
						'',
						2
					);
					
					add_submenu_page(
						'readmeonline',
						'Api',
						'api',
						'manage_options',
						'readmeonlineapi',
						function() {
							include RMOPATH.'/pages/api-setting.php';
						}
					);
				}
			);			
		endif;
		
		if(isset($_GET['page']) && in_array($_GET['page'],array('readmeonlineapi'))):		
			add_action(
				'admin_enqueue_scripts',
				function() {
					wp_enqueue_style(
						'rmo-bootstrap-css',
						'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css'
					);
					
					wp_enqueue_style(
						'rmo-style-css',
						'http://www.quiltemagasinet.no/wp-content/plugins/readmeonline-api/css/style.css'
					);
					
					wp_register_script(
						'rmo-bootstrap-js',
						'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js'
					);
					
					wp_register_script(
						'rmo-bootstrap-js',
						'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'
					);
				}
			);
		endif;
		
		add_action('rest_api_init',function() {	
		
			register_rest_route(
				'readmeonline',
				'/element/',
				array(
					'methods' => 'GET',
					'callback' => function() {
						if($_SERVER['REQUEST_METHOD'] === 'GET'):
									
							global $wpdb;
											
							$element = isset($_GET['element']) ? $_GET['element']:false;
							$ids = isset($_GET['id']) ? $_GET['id']:false;
							$css = isset($_GET['css']) ? true:false;
							$cat = isset($_GET['category']) && !empty($_GET['category'])
								? $_GET['category']
								:false;
							
							$ret['error'] = true;
							$ret['message'] = 'no data';
							
							
							if($element == "categories"):
								$cat = get_categories();
								
								if(!empty($cat)):
									$ret['error'] = false;
									$ret['message'] = "";
									$ret['data']['categories'] = $cat;									
								endif;
								
							endif;
							if ($element == "pages") {
								// Retrieve pages using the default get_pages function
								$args = [
									'sort_column' => 'post_title', // Sort pages by title
									'post_status' => ['publish', 'draft'], // Include published and draft pages
								];
								$pages = get_pages($args);
							
								if (!empty($pages)) {
									$pageData = [];
									foreach ($pages as $page) {
										$pageData[$page->ID] = [
											'name' => $page->post_name,
											'title' => $page->post_title,
											'id' => $page->ID,
											'guid' => $page->guid,
											'post_status' => $page->post_status,
										];
									}
							
									$ret['error'] = false;
									$ret['message'] = "";
									$ret['data']['pages'] = $pageData;
								} else {
									$ret['error'] = true;
									$ret['message'] = "No pages found";
								}
							}
							
							if($css):
								$ret['data']['css'] = get_stylesheet_uri();
							endif;
							
							if($element == 'inhold'):
								
							endif;
							
							if($element == 'posts'):
							
								function toText($data = null) {
									$toText = '';
									if(is_array($data) && count($data)):
										$toText = implode(', ', array_map(
											function ($v, $k) {
												$val = is_int($v) ? $v:'"'.$v.'"';					
												return $val;
											}, 
											$data, 
											array_keys($data)
										));	
									endif;
									return $toText;
								}
							$chooseCategery = !empty($cat) ? ' AND t.term_id = '.$cat.' ':"";
							
							$postId = "";
							
							if($ids):
							$ids = unserialize($ids);
							$postId = empty($ids) ?
									" AND p.ID = ".$ids." ":
									" AND p.ID IN(".toText($ids).") ";
							endif;
							
							$pos = $wpdb->get_results('
								SELECT p.ID,
									p.post_title,
									p.post_name,
									p.post_type,
									p.guid,
									p.post_status
								FROM '.$wpdb->posts.' p
								LEFT JOIN '.$wpdb->term_relationships.' rel ON 
									rel.object_id = p.ID
								LEFT JOIN '.$wpdb->term_taxonomy.' tax ON 
									tax.term_taxonomy_id = rel.term_taxonomy_id
								LEFT JOIN '.$wpdb->terms.' t ON 
									t.term_id = tax.term_id
								WHERE 1 AND
								p.post_type IN ("post") AND
								p.post_status IN ("publish", "draft") AND   /* <- Include draft here */
								tax.taxonomy = "category"
								'.$chooseCategery.'
								'.$postId.'
								ORDER BY p.post_title
							');

							
						if(!empty($pos)):
									$posts = array();
									
									foreach($pos as $p => $k):
							$posts[$k->ID]['name'] = $k->post_name;
							$posts[$k->ID]['title'] = $k->post_title;
							$posts[$k->ID]['id'] = $k->ID;
							$posts[$k->ID]['guid'] = $k->guid;
							$posts[$k->ID]['post_status'] = $k->post_status;
							$cat = get_the_category($k->ID);
							
							foreach($cat as $c => $n):
								$i = $n->term_taxonomy_id;
								$posts[$k->ID]['category'][$i]['slug'] = $n->slug;
								$posts[$k->ID]['category'][$i]['name'] = $n->name;
							endforeach;								
							
									endforeach;									
									$ret['error'] = false;
									$ret['data']['count'] = count($pos);
									$ret['message'] = "";
									$ret['data']['posts'] = $posts;
									$ret['data']['style'] = get_stylesheet_uri();
								endif;
							endif;
												
							return $ret;
						endif;
					}
				)
			);
			
	register_rest_route(
				'readmeonline',
				'/users/',
				array(
					'methods'	=> 'GET',
					'callback' => function($data) {
						
						$res = array();
						$login = false;
						
						$res['login'] = 0;
						
						$username = isset($_GET['username']) ? $_GET['username']:false;
						$password = isset($_GET['password']) ? $_GET['password']:false;
						$remind = isset($_GET['remind']) ? $_GET['remind']:false;
						
						if(filter_var($username,FILTER_VALIDATE_EMAIL)):
							
							$user = get_user_by('email',$username);
							$userid = $user->ID;
							$ckPassword = wp_check_password(
								$password,
								$user->user_pass,
								$user->ID
							);
							
							$login = $ckPassword;
							
						else:
							$user = get_user_by('login',$username);
							$userid = $user->ID;
							$ckPassword = wp_check_password(
								$password,
								$user->user_pass,
								$user->ID
							);
							
							$login = $ckPassword;
							
						endif;
						
						if($this->activeWC)
							if($login):
								if(
	wc_memberships_is_user_active_member($user_id,'gratis-premium-abonnement')||
	wc_memberships_is_user_active_member($user_id,'gratis-proveabonnement')||
	wc_memberships_is_user_active_member($user_id,'proveabonnement')||
	wc_memberships_is_user_active_member($user_id,'vip-abonnement')||
	wc_memberships_is_user_active_member($user_id,'premium-abonnement')
								):
								$res['access'] = true;
							else:
								$res['access'] = false;
							endif;
						endif;
						
						if(in_array('administrator',$user->roles)):
							$res['access'] = true;
						endif;
						
						$res['login'] = $login;
						
						return $res;
					}
				)
			);
			
			register_rest_route(
				'readmeonline',
				'/posts/',
				array(
					'methods'	=> 'POST',
					'callback' => function($data) {
						if($_POST):							
							
							$posts = array();
							
							foreach($_POST as $p => $id):
								if(!empty($id)):
									
									$pos = get_post($id);
									
									if($pos):
										$p = apply_filters( 'the_content', $pos->post_content );
										unset($pos->post_content);
										$thu_id = !empty(get_post_meta($id,'_thumbnail_id'))? get_post_meta($id,'_thumbnail_id')[0] : null;
										$pos->content = $p;
										$pos->author = get_the_author_meta('display_name',$pos->post_author);
										$pos->thumbnail = get_the_post_thumbnail($id);
										$pos->caption = get_the_post_thumbnail_caption($id);
										$pos->photographer = get_post_meta($thu_id,'photographer'); // added for photographer by me
										$posts[] = $pos;
									endif;
								endif;
							endforeach;
							
							return $posts;
						endif;						
						return false;
					},
				)
			);
			
			register_rest_route(
				'readmeonline',
				'/post/(?P<id>\d+)',
				array(
					'methods'	=> 'GET',
					'callback' => function($data) {
						if(isset($data['id'])):
						
							$ret['error'] = true;
							$ret['message'] = "";
							$ret['data'] = array();
							$ret['data']['style'] = get_stylesheet_uri();
							
							$pos = get_post($data['id']);
									
							if($pos):
								$p = apply_filters( 'the_content', $pos->post_content );
								unset($pos->post_content);
								
								$pos->content = $p;
								$pos->author = get_the_author_meta('display_name',$pos->post_author);
								$pos->thumbnail = get_the_post_thumbnail($id);
								
								$ret['error'] = false;
								$ret['data']['post'] = $pos;
							else:
								$ret['message'] = 'No post';
							endif;
						endif;	
											
						return $ret;
					},
				)
			);
			
		});
	}	
}