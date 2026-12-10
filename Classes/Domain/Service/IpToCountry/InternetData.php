<?php

declare(strict_types=1);
namespace In2code\Ipandlanguageredirect\Domain\Service\IpToCountry;

use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Class InternetData
 */
class InternetData extends AbstractIpToCountry implements IpToCountryInterface
{
    /**
     * Array for caching IPs and countries
     *
     * @var array
     */
    protected $ipAddresses = [];

    /**
     * Get CountryCode out of an IP address (use service api.internetdata.io over https, no key needed)
     *      Some ip addresses for testing:
     *          '217.72.208.133' => 'Germany'
     *          '27.121.255.4' =>  'Japan'
     *          '66.85.131.18' => 'United States'
     *      Possible call: https://api.internetdata.io/27.121.255.4
     *
     * @return string CountryCode (ISO 3166) like "de"
     */
    public function getCountryCodeFromIp(): string
    {
        $ipAddress = $this->getCurrentIpAddress();
        if (empty($this->ipAddresses[$ipAddress])) {
            $json = GeneralUtility::getUrl('https://api.internetdata.io/' . $ipAddress);
            if ($json === false) {
                throw new \LogicException('Error when try to connect to api.internetdata.io', 1796897101);
            }
            $this->ipAddresses[$ipAddress] = json_decode($json);
        }

        $geoInfo = $this->ipAddresses[$ipAddress];
        if (is_object($geoInfo) && !empty($geoInfo->location->country)) {
            return strtolower((string)$geoInfo->location->country);
        }

        throw new \LogicException('Country could not be determined from api.internetdata.io', 1796897102);
    }
}
