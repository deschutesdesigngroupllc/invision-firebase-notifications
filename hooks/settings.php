//<?php

/* To prevent PHP errors (extending class does not exist) revealing path */
if (!\defined('\IPS\SUITE_UNIQUE_KEY')) {
    exit;
}

class firebase_hook_settings extends _HOOK_CLASS_
{

    /* !Hook Data - DO NOT REMOVE */
    public static function hookData()
    {
        return array_merge_recursive(
            array (
            'settings' =>
            array (
            0 =>
            array (
            'selector' => '#elSettingsTabs > div.ipsColumns.ipsColumns_collapsePhone > div.ipsColumn.ipsColumn_wide > div.ipsBox.ipsPadding.sm:ipsPadding:half.ipsResponsive_pull.sm:ipsMargin_bottom > div.ipsSideMenu > ul.ipsSideMenu_list',
            'type' => 'add_inside_end',
            'content' => '<li>
	<a href="{url=\'app=firebase&module=settings&controller=settings\' seoTemplate=\'firebase_settings\'}" id="firebase_notifications" class="ipsType_normal ipsSideMenu_item " title="{lang=\'overview\'}" role="tab" aria-selected="">
		<i class="fa fa-google"> </i>
		{lang="__app_firebase_push"}
  	</a>
</li>',
            ),
            ),
            ),
            parent::hookData()
        );
    }
    /* End Hook Data */
}
