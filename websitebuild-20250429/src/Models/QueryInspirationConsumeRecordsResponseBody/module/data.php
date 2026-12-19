<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationConsumeRecordsResponseBody\module;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $amount;

    /**
     * @var string
     */
    public $amountStr;

    /**
     * @var string
     */
    public $attributionType;

    /**
     * @var string
     */
    public $consumeTime;

    /**
     * @var string
     */
    public $consumeType;

    /**
     * @var string
     */
    public $metaData;

    /**
     * @var string
     */
    public $recordKey;

    /**
     * @var string
     */
    public $sceneName;

    /**
     * @var string
     */
    public $siteId;

    /**
     * @var string
     */
    public $sourceEventId;
    protected $_name = [
        'amount' => 'Amount',
        'amountStr' => 'AmountStr',
        'attributionType' => 'AttributionType',
        'consumeTime' => 'ConsumeTime',
        'consumeType' => 'ConsumeType',
        'metaData' => 'MetaData',
        'recordKey' => 'RecordKey',
        'sceneName' => 'SceneName',
        'siteId' => 'SiteId',
        'sourceEventId' => 'SourceEventId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->amount) {
            $res['Amount'] = $this->amount;
        }

        if (null !== $this->amountStr) {
            $res['AmountStr'] = $this->amountStr;
        }

        if (null !== $this->attributionType) {
            $res['AttributionType'] = $this->attributionType;
        }

        if (null !== $this->consumeTime) {
            $res['ConsumeTime'] = $this->consumeTime;
        }

        if (null !== $this->consumeType) {
            $res['ConsumeType'] = $this->consumeType;
        }

        if (null !== $this->metaData) {
            $res['MetaData'] = $this->metaData;
        }

        if (null !== $this->recordKey) {
            $res['RecordKey'] = $this->recordKey;
        }

        if (null !== $this->sceneName) {
            $res['SceneName'] = $this->sceneName;
        }

        if (null !== $this->siteId) {
            $res['SiteId'] = $this->siteId;
        }

        if (null !== $this->sourceEventId) {
            $res['SourceEventId'] = $this->sourceEventId;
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
        if (isset($map['Amount'])) {
            $model->amount = $map['Amount'];
        }

        if (isset($map['AmountStr'])) {
            $model->amountStr = $map['AmountStr'];
        }

        if (isset($map['AttributionType'])) {
            $model->attributionType = $map['AttributionType'];
        }

        if (isset($map['ConsumeTime'])) {
            $model->consumeTime = $map['ConsumeTime'];
        }

        if (isset($map['ConsumeType'])) {
            $model->consumeType = $map['ConsumeType'];
        }

        if (isset($map['MetaData'])) {
            $model->metaData = $map['MetaData'];
        }

        if (isset($map['RecordKey'])) {
            $model->recordKey = $map['RecordKey'];
        }

        if (isset($map['SceneName'])) {
            $model->sceneName = $map['SceneName'];
        }

        if (isset($map['SiteId'])) {
            $model->siteId = $map['SiteId'];
        }

        if (isset($map['SourceEventId'])) {
            $model->sourceEventId = $map['SourceEventId'];
        }

        return $model;
    }
}
