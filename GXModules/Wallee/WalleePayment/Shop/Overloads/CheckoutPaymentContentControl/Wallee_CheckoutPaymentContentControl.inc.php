<?php

use GXModules\WalleePayment\Library\{Core\Settings\Options\Integration, Core\Settings\Struct\Settings, Core\Api\WebHooks\Service\WebhooksService};
use Wallee\Sdk\Model\{AddressCreate, Transaction, TransactionCreate};
use GXModules\WalleePayment\Library\Helper\WalleeHelper;

class Wallee_CheckoutPaymentContentControl extends Wallee_CheckoutPaymentContentControl_parent
{
    public function proceed()
    {
	    $settings = new Settings();
		$this->updateWebhooksSignature($settings);
	    $createdTransaction = $this->createRemoteTransaction($settings);
	    $_SESSION['createdTransactionId'] = $createdTransaction->getId();

		$_SESSION['gm_error_message'] = $this->getErrorMessage();
		return parent::proceed();
    }

	/**
	 * We update webhooks to use signature
	 * 
     * @throws \Wallee\Sdk\ApiException
     * @throws \Wallee\Sdk\Http\ConnectionException
     * @throws \Wallee\Sdk\VersioningException
     */
	private function updateWebhooksSignature(Settings $settings): void
	{
		if (!$settings->isWebhookSignatureEnabled() && !empty($settings->getUserId()) 
			&& !empty($settings->getSpaceId()) && !empty($settings->getApplicationKey())) {
			$webHooksService = new WebHooksService(MainFactory::create('WalleeStorage'));
			$webHooksService->update();
		}
	}

    /**
     * @return string
     * @throws \Wallee\Sdk\ApiException
     * @throws \Wallee\Sdk\Http\ConnectionException
     * @throws \Wallee\Sdk\VersioningException
     */
    private function getErrorMessage()
    {
        $transactionId = $_SESSION['createdTransactionId'] ?? null;

	    if (!isset($_GET['payment_error']) || empty($transactionId)) {
	        return '';
	    }

	    $settings = new Settings();
	    $transaction = $settings->getApiClient()->getTransactionService()->read($settings->getSpaceId(), $_SESSION['createdTransactionId']);
	    $languageTextManager = MainFactory::create_object(LanguageTextManager::class, array(), true);
	    if (!empty($_GET['payment_error'])) {
	        return $languageTextManager->get_text($_GET['payment_error'], 'wallee');
	    }

	    return $transaction->getUserFailureMessage();
    }

	private function createRemoteTransaction(Settings $settings): Transaction
	{
		$lineItems = [];
		$billingAddress = $this->getBillingAddress($settings);
		$shippingAddress = $this->getShippingAddress($settings);
		$transactionPayload = new TransactionCreate();
		$transactionPayload->setCurrency($_SESSION['currency']);
		$transactionPayload->setLineItems($lineItems);
		$transactionPayload->setBillingAddress($billingAddress);
		$transactionPayload->setShippingAddress($shippingAddress);
		$transactionPayload->setMetaData([
		  'spaceId' => $settings->getSpaceId(),
		]);
		$transactionPayload->setSpaceViewId($settings->getSpaceViewId());
		$transactionPayload->setAutoConfirmationEnabled(getenv('WALLEE_AUTOCONFIRMATION_ENABLED') ?: false);

		if ($settings->getIntegration() === Integration::PAYMENT_PAGE) {
			$paymentMethodConfigurationId = WalleeHelper::getPaymentMethodConfigurationId();
			if ($paymentMethodConfigurationId) {
				$transactionPayload->setAllowedPaymentMethodConfigurations([$paymentMethodConfigurationId]);
			}
		}

		$transactionPayload->setSuccessUrl(xtc_href_link(FILENAME_CHECKOUT_SUCCESS, '', 'SSL'));
		$transactionPayload->setFailedUrl(xtc_href_link(FILENAME_CHECKOUT_PAYMENT . '?payment_error', '', 'SSL'));
		$createdTransaction = $settings->getApiClient()->getTransactionService()->create($settings->getSpaceId(), $transactionPayload);

		return $createdTransaction;
	}

	/**
	 * With GDPR mode enabled only the country is sent, so that the available payment methods can still be
	 * determined; the customer's personal data is transmitted once the order is confirmed with a
	 * Wallee payment method (see Wallee_CheckoutProcessProcess::confirmTransaction()).
	 */
	private function getBillingAddress(Settings $settings): AddressCreate
	{
		$billingAddress = new AddressCreate();
		$billingAddress->setCountry($_SESSION['customer_country_iso']);
		if ($settings->isGdprModeEnabled()) {
			return $billingAddress;
		}

		$billingAddress->setFamilyName($_SESSION['customer_last_name']);
		$billingAddress->setGivenName($_SESSION['customer_first_name']);

		return $billingAddress;
	}

	private function getShippingAddress(Settings $settings): AddressCreate
	{
		$shippingAddress = new AddressCreate();
		$shippingAddress->setCountry($_SESSION['customer_country_iso']);
		if ($settings->isGdprModeEnabled()) {
			return $shippingAddress;
		}

		$shippingAddress->setFamilyName($_SESSION['customer_last_name']);
		$shippingAddress->setGivenName($_SESSION['customer_first_name']);

		return $shippingAddress;
	}
}
