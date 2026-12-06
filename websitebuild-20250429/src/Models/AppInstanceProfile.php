<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppInstanceProfile\independentDeployment;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppInstanceProfile\siteBrand;

class AppInstanceProfile extends Model
{
    /**
     * @var string
     */
    public $applicationType;

    /**
     * @var string
     */
    public $applicationTypeText;

    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $caseAuditStatus;

    /**
     * @var string
     */
    public $caseShelfStatus;

    /**
     * @var string
     */
    public $chatbiTaskId;

    /**
     * @var string
     */
    public $chatbiTaskStatus;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $customerService;

    /**
     * @var string
     */
    public $deployArea;

    /**
     * @var string
     */
    public $icpbaNo;

    /**
     * @var independentDeployment
     */
    public $independentDeployment;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var bool
     */
    public $openChatBi;

    /**
     * @var string
     */
    public $ordTime;

    /**
     * @var string
     */
    public $orderId;

    /**
     * @var string
     */
    public $payTime;

    /**
     * @var string
     */
    public $previewUrl;

    /**
     * @var string
     */
    public $productEdition;

    /**
     * @var int
     */
    public $productEditionRevision;

    /**
     * @var string
     */
    public $seoSite;

    /**
     * @var string
     */
    public $shareRenderWatermark;

    /**
     * @var string
     */
    public $siteAccessUrl;

    /**
     * @var siteBrand
     */
    public $siteBrand;

    /**
     * @var string
     */
    public $siteVersion;

    /**
     * @var string
     */
    public $siteVersionText;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $templateEtag;

    /**
     * @var string
     */
    public $templateId;

    /**
     * @var string
     */
    public $upgradeStatus;
    protected $_name = [
        'applicationType' => 'ApplicationType',
        'applicationTypeText' => 'ApplicationTypeText',
        'bizId' => 'BizId',
        'caseAuditStatus' => 'CaseAuditStatus',
        'caseShelfStatus' => 'CaseShelfStatus',
        'chatbiTaskId' => 'ChatbiTaskId',
        'chatbiTaskStatus' => 'ChatbiTaskStatus',
        'commodityCode' => 'CommodityCode',
        'customerService' => 'CustomerService',
        'deployArea' => 'DeployArea',
        'icpbaNo' => 'IcpbaNo',
        'independentDeployment' => 'IndependentDeployment',
        'instanceId' => 'InstanceId',
        'openChatBi' => 'OpenChatBi',
        'ordTime' => 'OrdTime',
        'orderId' => 'OrderId',
        'payTime' => 'PayTime',
        'previewUrl' => 'PreviewUrl',
        'productEdition' => 'ProductEdition',
        'productEditionRevision' => 'ProductEditionRevision',
        'seoSite' => 'SeoSite',
        'shareRenderWatermark' => 'ShareRenderWatermark',
        'siteAccessUrl' => 'SiteAccessUrl',
        'siteBrand' => 'SiteBrand',
        'siteVersion' => 'SiteVersion',
        'siteVersionText' => 'SiteVersionText',
        'source' => 'Source',
        'templateEtag' => 'TemplateEtag',
        'templateId' => 'TemplateId',
        'upgradeStatus' => 'UpgradeStatus',
    ];

    public function validate()
    {
        if (null !== $this->independentDeployment) {
            $this->independentDeployment->validate();
        }
        if (null !== $this->siteBrand) {
            $this->siteBrand->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationType) {
            $res['ApplicationType'] = $this->applicationType;
        }

        if (null !== $this->applicationTypeText) {
            $res['ApplicationTypeText'] = $this->applicationTypeText;
        }

        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->caseAuditStatus) {
            $res['CaseAuditStatus'] = $this->caseAuditStatus;
        }

        if (null !== $this->caseShelfStatus) {
            $res['CaseShelfStatus'] = $this->caseShelfStatus;
        }

        if (null !== $this->chatbiTaskId) {
            $res['ChatbiTaskId'] = $this->chatbiTaskId;
        }

        if (null !== $this->chatbiTaskStatus) {
            $res['ChatbiTaskStatus'] = $this->chatbiTaskStatus;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->customerService) {
            $res['CustomerService'] = $this->customerService;
        }

        if (null !== $this->deployArea) {
            $res['DeployArea'] = $this->deployArea;
        }

        if (null !== $this->icpbaNo) {
            $res['IcpbaNo'] = $this->icpbaNo;
        }

        if (null !== $this->independentDeployment) {
            $res['IndependentDeployment'] = null !== $this->independentDeployment ? $this->independentDeployment->toArray($noStream) : $this->independentDeployment;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->openChatBi) {
            $res['OpenChatBi'] = $this->openChatBi;
        }

        if (null !== $this->ordTime) {
            $res['OrdTime'] = $this->ordTime;
        }

        if (null !== $this->orderId) {
            $res['OrderId'] = $this->orderId;
        }

        if (null !== $this->payTime) {
            $res['PayTime'] = $this->payTime;
        }

        if (null !== $this->previewUrl) {
            $res['PreviewUrl'] = $this->previewUrl;
        }

        if (null !== $this->productEdition) {
            $res['ProductEdition'] = $this->productEdition;
        }

        if (null !== $this->productEditionRevision) {
            $res['ProductEditionRevision'] = $this->productEditionRevision;
        }

        if (null !== $this->seoSite) {
            $res['SeoSite'] = $this->seoSite;
        }

        if (null !== $this->shareRenderWatermark) {
            $res['ShareRenderWatermark'] = $this->shareRenderWatermark;
        }

        if (null !== $this->siteAccessUrl) {
            $res['SiteAccessUrl'] = $this->siteAccessUrl;
        }

        if (null !== $this->siteBrand) {
            $res['SiteBrand'] = null !== $this->siteBrand ? $this->siteBrand->toArray($noStream) : $this->siteBrand;
        }

        if (null !== $this->siteVersion) {
            $res['SiteVersion'] = $this->siteVersion;
        }

        if (null !== $this->siteVersionText) {
            $res['SiteVersionText'] = $this->siteVersionText;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->templateEtag) {
            $res['TemplateEtag'] = $this->templateEtag;
        }

        if (null !== $this->templateId) {
            $res['TemplateId'] = $this->templateId;
        }

        if (null !== $this->upgradeStatus) {
            $res['UpgradeStatus'] = $this->upgradeStatus;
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
        if (isset($map['ApplicationType'])) {
            $model->applicationType = $map['ApplicationType'];
        }

        if (isset($map['ApplicationTypeText'])) {
            $model->applicationTypeText = $map['ApplicationTypeText'];
        }

        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['CaseAuditStatus'])) {
            $model->caseAuditStatus = $map['CaseAuditStatus'];
        }

        if (isset($map['CaseShelfStatus'])) {
            $model->caseShelfStatus = $map['CaseShelfStatus'];
        }

        if (isset($map['ChatbiTaskId'])) {
            $model->chatbiTaskId = $map['ChatbiTaskId'];
        }

        if (isset($map['ChatbiTaskStatus'])) {
            $model->chatbiTaskStatus = $map['ChatbiTaskStatus'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['CustomerService'])) {
            $model->customerService = $map['CustomerService'];
        }

        if (isset($map['DeployArea'])) {
            $model->deployArea = $map['DeployArea'];
        }

        if (isset($map['IcpbaNo'])) {
            $model->icpbaNo = $map['IcpbaNo'];
        }

        if (isset($map['IndependentDeployment'])) {
            $model->independentDeployment = independentDeployment::fromMap($map['IndependentDeployment']);
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['OpenChatBi'])) {
            $model->openChatBi = $map['OpenChatBi'];
        }

        if (isset($map['OrdTime'])) {
            $model->ordTime = $map['OrdTime'];
        }

        if (isset($map['OrderId'])) {
            $model->orderId = $map['OrderId'];
        }

        if (isset($map['PayTime'])) {
            $model->payTime = $map['PayTime'];
        }

        if (isset($map['PreviewUrl'])) {
            $model->previewUrl = $map['PreviewUrl'];
        }

        if (isset($map['ProductEdition'])) {
            $model->productEdition = $map['ProductEdition'];
        }

        if (isset($map['ProductEditionRevision'])) {
            $model->productEditionRevision = $map['ProductEditionRevision'];
        }

        if (isset($map['SeoSite'])) {
            $model->seoSite = $map['SeoSite'];
        }

        if (isset($map['ShareRenderWatermark'])) {
            $model->shareRenderWatermark = $map['ShareRenderWatermark'];
        }

        if (isset($map['SiteAccessUrl'])) {
            $model->siteAccessUrl = $map['SiteAccessUrl'];
        }

        if (isset($map['SiteBrand'])) {
            $model->siteBrand = siteBrand::fromMap($map['SiteBrand']);
        }

        if (isset($map['SiteVersion'])) {
            $model->siteVersion = $map['SiteVersion'];
        }

        if (isset($map['SiteVersionText'])) {
            $model->siteVersionText = $map['SiteVersionText'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['TemplateEtag'])) {
            $model->templateEtag = $map['TemplateEtag'];
        }

        if (isset($map['TemplateId'])) {
            $model->templateId = $map['TemplateId'];
        }

        if (isset($map['UpgradeStatus'])) {
            $model->upgradeStatus = $map['UpgradeStatus'];
        }

        return $model;
    }
}
