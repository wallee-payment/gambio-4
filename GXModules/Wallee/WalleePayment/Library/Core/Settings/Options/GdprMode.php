<?php declare(strict_types=1);

namespace GXModules\WalleePayment\Library\Core\Settings\Options;

/**
 * Possible values of the "GDPR Mode" setting.
 *
 * When enabled, no customer data is sent to the portal when the pending transaction is
 * created on checkout load; the customer's addresses are only transmitted once the
 * customer confirms an order with a Wallee payment method.
 */
class GdprMode {

	public const ENABLED  = 'enabled';
	public const DISABLED = 'disabled';

	/**
	 * Gets allowable values of the enum
	 * @return string[]
	 */
	public static function getAllowableEnumValues(): array
	{
		return [
			self::ENABLED,
			self::DISABLED,
		];
	}
}
