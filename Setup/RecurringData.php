<?php

namespace Verifico\Ageverify\Setup;

use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Integration\Model\ConfigBasedIntegrationManager;
use Verifico\Ageverify\Model\Config;

/**
 * Runs on every setup:upgrade: creates or updates the integration and grants it
 * the permissions in etc/integration/api.xml.
 */
class RecurringData implements InstallDataInterface
{
    public function __construct(
        private State $appState,
        private ConfigBasedIntegrationManager $integrationManager,
        private Config $unityConfig
    ) {
    }

    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context): void
    {
        // Granting permissions builds the admin ACL, which needs an area. Without one Magento
        // logs "Could not create an acl object: Area code is not set" and grants nothing.
        $this->appState->emulateAreaCode(
            Area::AREA_ADMINHTML,
            // Name must match etc/integration/config.xml
            fn () => $this->integrationManager->processIntegrationConfig([$this->unityConfig->getUnityIntegrationRef()])
        );
    }
}
