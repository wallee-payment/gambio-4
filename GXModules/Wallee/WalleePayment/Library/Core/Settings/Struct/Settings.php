<?php declare(strict_types=1);

namespace GXModules\WalleePayment\Library\Core\Settings\Struct;

use GXModules\WalleePayment\Library\Core\Settings\Options\GdprMode;
use Wallee\Sdk\ApiClient;

/**
 * Class Settings
 *
 * @package WalleePayment\Core\Settings\Struct
 */
class Settings {

	public const SHOP_SYSTEM = 'x-meta-shop-system';
	public const SHOP_SYSTEM_VERSION = 'x-meta-shop-system-version';
	public const SHOP_SYSTEM_AND_VERSION = 'x-meta-shop-system-and-version';
	public const PLUGIN_SYSTEM_VERSION = 'x-meta-plugin-version';

    /**
	 * @var \Wallee\Sdk\ApiClient
	 */
	protected $apiClient;

	/**
	 * Enable module
	 *
	 * @var bool
	 */
	protected $active;

	/**
	 * Application Key
	 *
	 * @var string
	 */
	protected $applicationKey;

	/**
	 * Enable emails
	 *
	 * @var bool
	 */
	protected $confirmationEmailSendEnabled;

	/**
	 * GDPR mode (see GdprMode::ENABLED / GdprMode::DISABLED)
	 *
	 * @var string
	 */
	protected $gdprMode;

	/**
	 * Preferred integration
	 *
	 * @var string
	 */
	protected $integration;

	/**
	 * Enforce line item consistency
	 *
	 * @var bool
	 */
	protected $lineItemConsistencyEnabled;

	/**
	 * Enable storefront invoice download
	 *
	 * @var bool
	 */
	protected $storefrontInvoiceDownloadEnabled;

	/**
	 * Enforce signature usage for webhook listeners
	 *
	 * @var bool
	 */
	protected $webhookSignatureEnabled;

	/**
	 * Space Id
	 *
	 * @var int
	 */
	protected $spaceId;

	/**
	 * Space View Id
	 *
	 * @var ?int
	 */
	protected $spaceViewId;

	/**
	 * User id
	 *
	 * @var int
	 */
	protected $userId;

	/**
	 * @param $configuration
	 */
	public function __construct($configuration = null) {

		if ($configuration === null) {
			$configuration = \MainFactory::create('WalleeStorage');
		}

		$this->setActive((bool) $configuration->get('active'));
		$this->setUserId((int) $configuration->get('user_id'));
		$this->setSpaceId((int) $configuration->get('space_id'));
		$this->setSpaceViewId((int) $configuration->get('space_view_id'));
		$this->setApplicationKey($configuration->get('application_key'));
		$this->setIntegration($configuration->get('integration'));
		$this->setGdprMode((string) $configuration->get('gdpr_mode'));
		$this->setLineItemConsistencyEnabled((bool) $configuration->get('line_item_consistency'));
		$this->setConfirmationEmailSendEnabled((bool) $configuration->get('send_order_confirmation_email'));
		$this->setStorefrontInvoiceDownloadEnabled((bool) $configuration->get('invoice_download'));
		$this->setWebhookSignatureEnabled((bool) $configuration->get('enforce_webhook_signature'));
	}

	/**
	 * @return bool
	 */
	public function isWebhookSignatureEnabled(): bool
	{
		return boolval($this->webhookSignatureEnabled);
	}

	/**
	 * @param bool $webhookSignatureEnabled
	 */
	protected function setWebhookSignatureEnabled(bool $webhookSignatureEnabled): void
	{
		$this->webhookSignatureEnabled = $webhookSignatureEnabled;
	}

	/**
	 * @return bool
	 */
	public function isConfirmationEmailSendEnabled(): bool
	{
		return boolval($this->confirmationEmailSendEnabled);
	}

	/**
	 * @param bool $confirmationEmailSendEnabled
	 */
	protected function setConfirmationEmailSendEnabled(bool $confirmationEmailSendEnabled): void
	{
		$this->confirmationEmailSendEnabled = $confirmationEmailSendEnabled;
	}


	/**
	 * @return string
	 */
	public function getIntegration(): string
	{
		return strval($this->integration);
	}

	/**
	 * @param string $integration
	 */
	protected function setIntegration(string $integration): void
	{
		$this->integration = $integration;
	}

	/**
	 * Whether customer data must be withheld from the pending transaction until the
	 * customer confirms an order with a Wallee payment method.
	 *
	 * @return bool
	 */
	public function isGdprModeEnabled(): bool
	{
		return $this->gdprMode === GdprMode::ENABLED;
	}

	/**
	 * @param string $gdprMode
	 */
	protected function setGdprMode(string $gdprMode): void
	{
		$this->gdprMode = $gdprMode;
	}

	/**
	 * @return bool
	 */
	public function isLineItemConsistencyEnabled(): bool
	{
		return boolval($this->lineItemConsistencyEnabled);
	}

	/**
	 * @param bool $lineItemConsistencyEnabled
	 */
	protected function setLineItemConsistencyEnabled(bool $lineItemConsistencyEnabled): void
	{
		$this->lineItemConsistencyEnabled = $lineItemConsistencyEnabled;
	}

	/**
	 * @return bool
	 */
	public function isStorefrontInvoiceDownloadEnabled(): bool
	{
		return boolval($this->storefrontInvoiceDownloadEnabled);
	}

	/**
	 * @param bool $storefrontInvoiceDownloadEnabled
	 */
	protected function setStorefrontInvoiceDownloadEnabled(bool $storefrontInvoiceDownloadEnabled): void
	{
		$this->storefrontInvoiceDownloadEnabled = $storefrontInvoiceDownloadEnabled;
	}

	/**
	 * @return bool
	 */
	public function isActive(): bool
	{
		return boolval($this->actice);
	}

	/**
	 * @param bool $active
	 */
	protected function setActive(bool $active): void
	{
		$this->active = $active;
	}

	/**
	 * @return int
	 */
	public function getSpaceId(): int
	{
		return intval($this->spaceId);
	}

	/**
	 * @param int $spaceId
	 */
	protected function setSpaceId(int $spaceId): void
	{
		$this->spaceId = $spaceId;
	}

	/**
	 * @return int|null
	 */
	public function getSpaceViewId(): ?int
	{
		if (!empty($this->spaceViewId) && is_numeric($this->spaceViewId)) {
			return intval($this->spaceViewId);
		}

		return null;
	}

	/**
	 * @param int $spaceViewId
	 */
	protected function setSpaceViewId(int $spaceViewId): void
	{
		$this->spaceViewId = $spaceViewId;
	}

	/**
	 * Get SDK ApiClient
	 *
	 * @return \Wallee\Sdk\ApiClient
	 */
	public function getApiClient(): ApiClient
	{
		if (is_null($this->apiClient)) {
			$this->apiClient   = new ApiClient($this->getUserId(), $this->getApplicationKey());
			$apiClientBasePath = getenv('WALLEE_API_BASE_PATH') ? getenv('WALLEE_API_BASE_PATH') : $this->apiClient->getBasePath();
			$this->apiClient->setBasePath($apiClientBasePath);
			foreach (self::getDefaultHeaderData() as $key => $value) {
				$this->apiClient->addDefaultHeader($key, $value);
			}
		}
		return $this->apiClient;
	}

	/**
	 * @return int
	 */
	public function getUserId(): int
	{
		return intval($this->userId);
	}

	/**
	 * @param int $userId
	 */
	protected function setUserId(int $userId): void
	{
		$this->userId = $userId;
	}

	/**
	 * @return string
	 */
	public function getApplicationKey(): string
	{
		return strval($this->applicationKey);
	}

	/**
	 * @param string $applicationKey
	 */
	protected function setApplicationKey(string $applicationKey): void
	{
		$this->applicationKey = $applicationKey;
	}

	/**
	 * @return array
	 */
	protected static function getDefaultHeaderData()
	{
		$gx_version = include DIR_FS_CATALOG . 'release_info.php';
	
		$shop_version = str_replace('v', '', $gx_version);
		[$major_version, $minor_version, $_] = explode('.', $shop_version, 3);
		return [
			self::SHOP_SYSTEM             => 'gambio',
			self::SHOP_SYSTEM_VERSION     => $shop_version,
			self::SHOP_SYSTEM_AND_VERSION => 'gambio-' . $major_version . '.' . $minor_version,
			self::PLUGIN_SYSTEM_VERSION   => '1.0.33',
		];
	}
}