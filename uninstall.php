<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
delete_option('wbt_disabled');
delete_option('wbt_extensions');
