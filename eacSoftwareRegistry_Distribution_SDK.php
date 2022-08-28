<?php
/**
 * EarthAsylum Consulting {eac} Software Registration Server - Distribution SDK
 *
 * @category	WordPress Plugin
 * @package		{eac}SoftwareRegistry Distribution SDK
 * @author		Kevin Burkholder <KBurkholder@EarthAsylum.com>
 * @copyright	Copyright (c) 2022 EarthAsylum Consulting <www.earthasylum.com>
 * @version		1.x
 * @uses		{eac}SoftwareRegistry
 *
 * @wordpress-plugin
 * Plugin Name:	        {eac}SoftwareRegistry Distribution SDK
 * Description:	        Software Registration Server Distribution SDK - generate custom PHP packages that can be include in your project to register your product with your registration server.
 * Version:	            1.0.2
 * Requires at least:   5.5.0
 * Tested up to:        6.0
 * Requires PHP:        7.2
 * Plugin URI:        	https://swregistry.earthasylum.com/software-registry-sdk/
 * Author:				EarthAsylum Consulting
 * Author URI:			http://www.earthasylum.com
 * License: 			GPLv3 or later
 * License URI: 		https://www.gnu.org/licenses/gpl.html
 * Text Domain:			eacSoftwareRegistry
 * Domain Path:			/languages
 */

/**
 * This simple plugin file responds to the 'eacSoftwareRegistry_load_extensions' filter to load additional extensions.
 * Using this method prevents overwriting extensions when the plugin is updated or reinstalled.
 */

namespace EarthAsylumConsulting;

define('EAC_SOFTWARE_REGISTRY_SDK', dirname(__FILE__));

class eacSoftwareRegistry_Distribution_SDK
{
	/**
	 * constructor method
	 *
	 * @return	void
	 */
	public function __construct()
	{
		/**
		 * eacSoftwareRegistry_load_extensions - get the extensions directory to load
		 *
		 * @param 	array	$extensionDirectories - array of [plugin_slug => plugin_directory]
		 * @return	array	updated $extensionDirectories
		 */
		add_filter( 'eacSoftwareRegistry_load_extensions',	function($extensionDirectories)
			{
				$extensionDirectories[ plugin_basename( __FILE__ ) ] = [plugin_dir_path( __FILE__ )];
				return $extensionDirectories;
			}
		);
		/*
		 * on plugin_action_links_ filter, add 'Settings' link
		 */
		if (is_admin() && class_exists('\EarthAsylumConsulting\eacSoftwareRegistry'))
		{
			add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ),function($pluginLinks, $pluginFile, $pluginData)
				{
					return array_merge(
						[
							eacSoftwareRegistry::getSettingsLink($pluginData['Name'],'distribution'),
							eacSoftwareRegistry::getDocumentationLink($pluginData['Name'],$pluginData['slug']),
							eacSoftwareRegistry::getSupportLink($pluginData['Name'],$pluginData['slug']),
						],
						$pluginLinks
					);
				},20,3
			);
		}
	}
}
new \EarthAsylumConsulting\eacSoftwareRegistry_Distribution_SDK();
?>
