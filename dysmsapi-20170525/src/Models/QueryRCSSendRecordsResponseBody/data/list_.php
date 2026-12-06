<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSSendRecordsResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var int
     */
    public $bizId;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $errCode;

    /**
     * @var string
     */
    public $fallbackBizId;

    /**
     * @var string
     */
    public $fallbackStatus;

    /**
     * @var string
     */
    public $fallbackType;

    /**
     * @var string
     */
    public $inReplyToRcsId;

    /**
     * @var string
     */
    public $outId;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * @var string
     */
    public $rcsId;

    /**
     * @var int
     */
    public $rcsSize;

    /**
     * @var string
     */
    public $rcsTemplateCode;

    /**
     * @var string
     */
    public $rcsTemplateFormat;

    /**
     * @var string
     */
    public $readStatus;

    /**
     * @var string
     */
    public $readTime;

    /**
     * @var string
     */
    public $reportTime;

    /**
     * @var string
     */
    public $sendStatus;

    /**
     * @var string
     */
    public $sendTime;

    /**
     * @var string
     */
    public $sendType;

    /**
     * @var string
     */
    public $signName;
    protected $_name = [
        'bizId' => 'BizId',
        'content' => 'Content',
        'errCode' => 'ErrCode',
        'fallbackBizId' => 'FallbackBizId',
        'fallbackStatus' => 'FallbackStatus',
        'fallbackType' => 'FallbackType',
        'inReplyToRcsId' => 'InReplyToRcsId',
        'outId' => 'OutId',
        'phoneNumber' => 'PhoneNumber',
        'rcsId' => 'RcsId',
        'rcsSize' => 'RcsSize',
        'rcsTemplateCode' => 'RcsTemplateCode',
        'rcsTemplateFormat' => 'RcsTemplateFormat',
        'readStatus' => 'ReadStatus',
        'readTime' => 'ReadTime',
        'reportTime' => 'ReportTime',
        'sendStatus' => 'SendStatus',
        'sendTime' => 'SendTime',
        'sendType' => 'SendType',
        'signName' => 'SignName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->errCode) {
            $res['ErrCode'] = $this->errCode;
        }

        if (null !== $this->fallbackBizId) {
            $res['FallbackBizId'] = $this->fallbackBizId;
        }

        if (null !== $this->fallbackStatus) {
            $res['FallbackStatus'] = $this->fallbackStatus;
        }

        if (null !== $this->fallbackType) {
            $res['FallbackType'] = $this->fallbackType;
        }

        if (null !== $this->inReplyToRcsId) {
            $res['InReplyToRcsId'] = $this->inReplyToRcsId;
        }

        if (null !== $this->outId) {
            $res['OutId'] = $this->outId;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->rcsId) {
            $res['RcsId'] = $this->rcsId;
        }

        if (null !== $this->rcsSize) {
            $res['RcsSize'] = $this->rcsSize;
        }

        if (null !== $this->rcsTemplateCode) {
            $res['RcsTemplateCode'] = $this->rcsTemplateCode;
        }

        if (null !== $this->rcsTemplateFormat) {
            $res['RcsTemplateFormat'] = $this->rcsTemplateFormat;
        }

        if (null !== $this->readStatus) {
            $res['ReadStatus'] = $this->readStatus;
        }

        if (null !== $this->readTime) {
            $res['ReadTime'] = $this->readTime;
        }

        if (null !== $this->reportTime) {
            $res['ReportTime'] = $this->reportTime;
        }

        if (null !== $this->sendStatus) {
            $res['SendStatus'] = $this->sendStatus;
        }

        if (null !== $this->sendTime) {
            $res['SendTime'] = $this->sendTime;
        }

        if (null !== $this->sendType) {
            $res['SendType'] = $this->sendType;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['ErrCode'])) {
            $model->errCode = $map['ErrCode'];
        }

        if (isset($map['FallbackBizId'])) {
            $model->fallbackBizId = $map['FallbackBizId'];
        }

        if (isset($map['FallbackStatus'])) {
            $model->fallbackStatus = $map['FallbackStatus'];
        }

        if (isset($map['FallbackType'])) {
            $model->fallbackType = $map['FallbackType'];
        }

        if (isset($map['InReplyToRcsId'])) {
            $model->inReplyToRcsId = $map['InReplyToRcsId'];
        }

        if (isset($map['OutId'])) {
            $model->outId = $map['OutId'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['RcsId'])) {
            $model->rcsId = $map['RcsId'];
        }

        if (isset($map['RcsSize'])) {
            $model->rcsSize = $map['RcsSize'];
        }

        if (isset($map['RcsTemplateCode'])) {
            $model->rcsTemplateCode = $map['RcsTemplateCode'];
        }

        if (isset($map['RcsTemplateFormat'])) {
            $model->rcsTemplateFormat = $map['RcsTemplateFormat'];
        }

        if (isset($map['ReadStatus'])) {
            $model->readStatus = $map['ReadStatus'];
        }

        if (isset($map['ReadTime'])) {
            $model->readTime = $map['ReadTime'];
        }

        if (isset($map['ReportTime'])) {
            $model->reportTime = $map['ReportTime'];
        }

        if (isset($map['SendStatus'])) {
            $model->sendStatus = $map['SendStatus'];
        }

        if (isset($map['SendTime'])) {
            $model->sendTime = $map['SendTime'];
        }

        if (isset($map['SendType'])) {
            $model->sendType = $map['SendType'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        return $model;
    }
}
