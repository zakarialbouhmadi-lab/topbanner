<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class TopBanner extends Module
{
    public function __construct()
    {
        $this->name = 'topbanner';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Zaki-LB';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Top Banner');
        $this->description = $this->l('Simple top banner');
    }

    public function install()
    {
        return parent::install() && $this->registerHook('displayAfterBodyOpeningTag');
    }

    public function uninstall()
    {
        Configuration::deleteByName('TOP_BANNER_TEXT');
        Configuration::deleteByName('TOP_BANNER_ENABLED');
        Configuration::deleteByName('TOP_BANNER_BG_COLOR');
        Configuration::deleteByName('TOP_BANNER_TEXT_COLOR');
        return parent::uninstall();
    }

    public function getContent()
    {
        $output = '';
        
        if (Tools::isSubmit('submitTopBannerConfig')) {
            $banner_text = Tools::getValue('TOP_BANNER_TEXT');
            $banner_enabled = Tools::getValue('TOP_BANNER_ENABLED');
            $bg_color = Tools::getValue('TOP_BANNER_BG_COLOR');
            $text_color = Tools::getValue('TOP_BANNER_TEXT_COLOR');
            
            Configuration::updateValue('TOP_BANNER_TEXT', $banner_text);
            Configuration::updateValue('TOP_BANNER_ENABLED', $banner_enabled);
            Configuration::updateValue('TOP_BANNER_BG_COLOR', $bg_color);
            Configuration::updateValue('TOP_BANNER_TEXT_COLOR', $text_color);
            
            $output .= $this->displayConfirmation($this->l('Settings updated'));
        }
        
        return $output . $this->displayForm();
    }

    public function displayForm()
    {
        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Top Banner Settings'),
                ),
                'input' => array(
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Enable Banner'),
                        'name' => 'TOP_BANNER_ENABLED',
                        'is_bool' => true,
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Yes')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('No')
                            )
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Banner Text'),
                        'name' => 'TOP_BANNER_TEXT',
                        'size' => 100,
                        'desc' => $this->l('Enter your banner text'),
                    ),
                    array(
                        'type' => 'color',
                        'label' => $this->l('Background Color'),
                        'name' => 'TOP_BANNER_BG_COLOR',
                        'size' => 20,
                    ),
                    array(
                        'type' => 'color',
                        'label' => $this->l('Text Color'),
                        'name' => 'TOP_BANNER_TEXT_COLOR',
                        'size' => 20,
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                )
            ),
        );

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->title = $this->displayName;
        $helper->show_toolbar = true;
        $helper->toolbar_scroll = true;
        $helper->submit_action = 'submitTopBannerConfig';

        $helper->fields_value['TOP_BANNER_ENABLED'] = Configuration::get('TOP_BANNER_ENABLED');
        $helper->fields_value['TOP_BANNER_TEXT'] = Configuration::get('TOP_BANNER_TEXT');
        $helper->fields_value['TOP_BANNER_BG_COLOR'] = Configuration::get('TOP_BANNER_BG_COLOR') ?: '#000000';
        $helper->fields_value['TOP_BANNER_TEXT_COLOR'] = Configuration::get('TOP_BANNER_TEXT_COLOR') ?: '#ffffff';

        return $helper->generateForm(array($fields_form));
    }

    public function hookDisplayAfterBodyOpeningTag($params)
    {
        if (!Configuration::get('TOP_BANNER_ENABLED')) {
            return '';
        }

        $banner_text = Configuration::get('TOP_BANNER_TEXT');
        if (empty($banner_text)) {
            return '';
        }

        $bg_color = Configuration::get('TOP_BANNER_BG_COLOR') ?: '#000000';
        $text_color = Configuration::get('TOP_BANNER_TEXT_COLOR') ?: '#ffffff';

        return '<div class="home-top-banner">' . htmlspecialchars($banner_text) . '</div>';
    }
}
