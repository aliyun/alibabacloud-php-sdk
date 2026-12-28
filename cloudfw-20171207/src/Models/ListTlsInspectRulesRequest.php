<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models;

use AlibabaCloud\Dara\Model;

class ListTlsInspectRulesRequest extends Model
{
    /**
     * @var string
     */
    public $associationStatus;

    /**
     * @var int
     */
    public $currentPage;

    /**
     * @var string
     */
    public $inspectMode;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $tlsInspectRuleDescription;

    /**
     * @var string
     */
    public $tlsInspectRuleId;

    /**
     * @var string
     */
    public $tlsInspectRuleName;

    /**
     * @var string
     */
    public $tlsInspectRuleStatus;

    /**
     * @var string
     */
    public $tlsInspectScopeId;
    protected $_name = [
        'associationStatus' => 'AssociationStatus',
        'currentPage' => 'CurrentPage',
        'inspectMode' => 'InspectMode',
        'pageSize' => 'PageSize',
        'source' => 'Source',
        'tlsInspectRuleDescription' => 'TlsInspectRuleDescription',
        'tlsInspectRuleId' => 'TlsInspectRuleId',
        'tlsInspectRuleName' => 'TlsInspectRuleName',
        'tlsInspectRuleStatus' => 'TlsInspectRuleStatus',
        'tlsInspectScopeId' => 'TlsInspectScopeId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->associationStatus) {
            $res['AssociationStatus'] = $this->associationStatus;
        }

        if (null !== $this->currentPage) {
            $res['CurrentPage'] = $this->currentPage;
        }

        if (null !== $this->inspectMode) {
            $res['InspectMode'] = $this->inspectMode;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->tlsInspectRuleDescription) {
            $res['TlsInspectRuleDescription'] = $this->tlsInspectRuleDescription;
        }

        if (null !== $this->tlsInspectRuleId) {
            $res['TlsInspectRuleId'] = $this->tlsInspectRuleId;
        }

        if (null !== $this->tlsInspectRuleName) {
            $res['TlsInspectRuleName'] = $this->tlsInspectRuleName;
        }

        if (null !== $this->tlsInspectRuleStatus) {
            $res['TlsInspectRuleStatus'] = $this->tlsInspectRuleStatus;
        }

        if (null !== $this->tlsInspectScopeId) {
            $res['TlsInspectScopeId'] = $this->tlsInspectScopeId;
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
        if (isset($map['AssociationStatus'])) {
            $model->associationStatus = $map['AssociationStatus'];
        }

        if (isset($map['CurrentPage'])) {
            $model->currentPage = $map['CurrentPage'];
        }

        if (isset($map['InspectMode'])) {
            $model->inspectMode = $map['InspectMode'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['TlsInspectRuleDescription'])) {
            $model->tlsInspectRuleDescription = $map['TlsInspectRuleDescription'];
        }

        if (isset($map['TlsInspectRuleId'])) {
            $model->tlsInspectRuleId = $map['TlsInspectRuleId'];
        }

        if (isset($map['TlsInspectRuleName'])) {
            $model->tlsInspectRuleName = $map['TlsInspectRuleName'];
        }

        if (isset($map['TlsInspectRuleStatus'])) {
            $model->tlsInspectRuleStatus = $map['TlsInspectRuleStatus'];
        }

        if (isset($map['TlsInspectScopeId'])) {
            $model->tlsInspectScopeId = $map['TlsInspectScopeId'];
        }

        return $model;
    }
}
