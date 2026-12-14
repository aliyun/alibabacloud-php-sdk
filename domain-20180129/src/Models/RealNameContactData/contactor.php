<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData;

use AlibabaCloud\Dara\Model;

class contactor extends Model
{
    /**
     * @var string
     */
    public $address;

    /**
     * @var string
     */
    public $city;

    /**
     * @var string
     */
    public $companyPinyin;

    /**
     * @var string
     */
    public $companySuoxie;

    /**
     * @var string
     */
    public $companyType;

    /**
     * @var string
     */
    public $country;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $faxArea;

    /**
     * @var string
     */
    public $faxExt;

    /**
     * @var string
     */
    public $faxNumber;

    /**
     * @var string
     */
    public $faxZone;

    /**
     * @var string
     */
    public $firstName;

    /**
     * @var string
     */
    public $lastName;

    /**
     * @var string
     */
    public $leader;

    /**
     * @var string
     */
    public $mobile;

    /**
     * @var string
     */
    public $postalCode;

    /**
     * @var string
     */
    public $province;

    /**
     * @var string
     */
    public $purpose;

    /**
     * @var string
     */
    public $registrantOrganization;

    /**
     * @var string
     */
    public $registrantType;

    /**
     * @var string
     */
    public $telArea;

    /**
     * @var string
     */
    public $telExt;

    /**
     * @var string
     */
    public $telZone;

    /**
     * @var string
     */
    public $telephone;

    /**
     * @var string
     */
    public $url;

    /**
     * @var string
     */
    public $zhAddress;

    /**
     * @var string
     */
    public $zhCity;

    /**
     * @var string
     */
    public $zhProvince;

    /**
     * @var string
     */
    public $zhRegistrantName;

    /**
     * @var string
     */
    public $zhRegistrantOrganization;
    protected $_name = [
        'address' => 'Address',
        'city' => 'City',
        'companyPinyin' => 'CompanyPinyin',
        'companySuoxie' => 'CompanySuoxie',
        'companyType' => 'CompanyType',
        'country' => 'Country',
        'email' => 'Email',
        'faxArea' => 'FaxArea',
        'faxExt' => 'FaxExt',
        'faxNumber' => 'FaxNumber',
        'faxZone' => 'FaxZone',
        'firstName' => 'FirstName',
        'lastName' => 'LastName',
        'leader' => 'Leader',
        'mobile' => 'Mobile',
        'postalCode' => 'PostalCode',
        'province' => 'Province',
        'purpose' => 'Purpose',
        'registrantOrganization' => 'RegistrantOrganization',
        'registrantType' => 'RegistrantType',
        'telArea' => 'TelArea',
        'telExt' => 'TelExt',
        'telZone' => 'TelZone',
        'telephone' => 'Telephone',
        'url' => 'Url',
        'zhAddress' => 'ZhAddress',
        'zhCity' => 'ZhCity',
        'zhProvince' => 'ZhProvince',
        'zhRegistrantName' => 'ZhRegistrantName',
        'zhRegistrantOrganization' => 'ZhRegistrantOrganization',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->address) {
            $res['Address'] = $this->address;
        }

        if (null !== $this->city) {
            $res['City'] = $this->city;
        }

        if (null !== $this->companyPinyin) {
            $res['CompanyPinyin'] = $this->companyPinyin;
        }

        if (null !== $this->companySuoxie) {
            $res['CompanySuoxie'] = $this->companySuoxie;
        }

        if (null !== $this->companyType) {
            $res['CompanyType'] = $this->companyType;
        }

        if (null !== $this->country) {
            $res['Country'] = $this->country;
        }

        if (null !== $this->email) {
            $res['Email'] = $this->email;
        }

        if (null !== $this->faxArea) {
            $res['FaxArea'] = $this->faxArea;
        }

        if (null !== $this->faxExt) {
            $res['FaxExt'] = $this->faxExt;
        }

        if (null !== $this->faxNumber) {
            $res['FaxNumber'] = $this->faxNumber;
        }

        if (null !== $this->faxZone) {
            $res['FaxZone'] = $this->faxZone;
        }

        if (null !== $this->firstName) {
            $res['FirstName'] = $this->firstName;
        }

        if (null !== $this->lastName) {
            $res['LastName'] = $this->lastName;
        }

        if (null !== $this->leader) {
            $res['Leader'] = $this->leader;
        }

        if (null !== $this->mobile) {
            $res['Mobile'] = $this->mobile;
        }

        if (null !== $this->postalCode) {
            $res['PostalCode'] = $this->postalCode;
        }

        if (null !== $this->province) {
            $res['Province'] = $this->province;
        }

        if (null !== $this->purpose) {
            $res['Purpose'] = $this->purpose;
        }

        if (null !== $this->registrantOrganization) {
            $res['RegistrantOrganization'] = $this->registrantOrganization;
        }

        if (null !== $this->registrantType) {
            $res['RegistrantType'] = $this->registrantType;
        }

        if (null !== $this->telArea) {
            $res['TelArea'] = $this->telArea;
        }

        if (null !== $this->telExt) {
            $res['TelExt'] = $this->telExt;
        }

        if (null !== $this->telZone) {
            $res['TelZone'] = $this->telZone;
        }

        if (null !== $this->telephone) {
            $res['Telephone'] = $this->telephone;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
        }

        if (null !== $this->zhAddress) {
            $res['ZhAddress'] = $this->zhAddress;
        }

        if (null !== $this->zhCity) {
            $res['ZhCity'] = $this->zhCity;
        }

        if (null !== $this->zhProvince) {
            $res['ZhProvince'] = $this->zhProvince;
        }

        if (null !== $this->zhRegistrantName) {
            $res['ZhRegistrantName'] = $this->zhRegistrantName;
        }

        if (null !== $this->zhRegistrantOrganization) {
            $res['ZhRegistrantOrganization'] = $this->zhRegistrantOrganization;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Address'])) {
            $model->address = $map['Address'];
        }

        if (isset($map['City'])) {
            $model->city = $map['City'];
        }

        if (isset($map['CompanyPinyin'])) {
            $model->companyPinyin = $map['CompanyPinyin'];
        }

        if (isset($map['CompanySuoxie'])) {
            $model->companySuoxie = $map['CompanySuoxie'];
        }

        if (isset($map['CompanyType'])) {
            $model->companyType = $map['CompanyType'];
        }

        if (isset($map['Country'])) {
            $model->country = $map['Country'];
        }

        if (isset($map['Email'])) {
            $model->email = $map['Email'];
        }

        if (isset($map['FaxArea'])) {
            $model->faxArea = $map['FaxArea'];
        }

        if (isset($map['FaxExt'])) {
            $model->faxExt = $map['FaxExt'];
        }

        if (isset($map['FaxNumber'])) {
            $model->faxNumber = $map['FaxNumber'];
        }

        if (isset($map['FaxZone'])) {
            $model->faxZone = $map['FaxZone'];
        }

        if (isset($map['FirstName'])) {
            $model->firstName = $map['FirstName'];
        }

        if (isset($map['LastName'])) {
            $model->lastName = $map['LastName'];
        }

        if (isset($map['Leader'])) {
            $model->leader = $map['Leader'];
        }

        if (isset($map['Mobile'])) {
            $model->mobile = $map['Mobile'];
        }

        if (isset($map['PostalCode'])) {
            $model->postalCode = $map['PostalCode'];
        }

        if (isset($map['Province'])) {
            $model->province = $map['Province'];
        }

        if (isset($map['Purpose'])) {
            $model->purpose = $map['Purpose'];
        }

        if (isset($map['RegistrantOrganization'])) {
            $model->registrantOrganization = $map['RegistrantOrganization'];
        }

        if (isset($map['RegistrantType'])) {
            $model->registrantType = $map['RegistrantType'];
        }

        if (isset($map['TelArea'])) {
            $model->telArea = $map['TelArea'];
        }

        if (isset($map['TelExt'])) {
            $model->telExt = $map['TelExt'];
        }

        if (isset($map['TelZone'])) {
            $model->telZone = $map['TelZone'];
        }

        if (isset($map['Telephone'])) {
            $model->telephone = $map['Telephone'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        if (isset($map['ZhAddress'])) {
            $model->zhAddress = $map['ZhAddress'];
        }

        if (isset($map['ZhCity'])) {
            $model->zhCity = $map['ZhCity'];
        }

        if (isset($map['ZhProvince'])) {
            $model->zhProvince = $map['ZhProvince'];
        }

        if (isset($map['ZhRegistrantName'])) {
            $model->zhRegistrantName = $map['ZhRegistrantName'];
        }

        if (isset($map['ZhRegistrantOrganization'])) {
            $model->zhRegistrantOrganization = $map['ZhRegistrantOrganization'];
        }

        return $model;
    }
}
