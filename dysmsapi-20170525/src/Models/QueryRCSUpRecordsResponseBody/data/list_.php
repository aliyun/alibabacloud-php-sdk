<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSUpRecordsResponseBody\data;

use AlibabaCloud\Dara\Model;

class list_ extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $inReplyToRcsId;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * @var string
     */
    public $rcsId;

    /**
     * @var string
     */
    public $sendTime;

    /**
     * @var string
     */
    public $signName;

    /**
     * @var string
     */
    public $templateCode;

    /**
     * @var string
     */
    public $upType;
    protected $_name = [
        'content' => 'Content',
        'inReplyToRcsId' => 'InReplyToRcsId',
        'phoneNumber' => 'PhoneNumber',
        'rcsId' => 'RcsId',
        'sendTime' => 'SendTime',
        'signName' => 'SignName',
        'templateCode' => 'TemplateCode',
        'upType' => 'UpType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->inReplyToRcsId) {
            $res['InReplyToRcsId'] = $this->inReplyToRcsId;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->rcsId) {
            $res['RcsId'] = $this->rcsId;
        }

        if (null !== $this->sendTime) {
            $res['SendTime'] = $this->sendTime;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->templateCode) {
            $res['TemplateCode'] = $this->templateCode;
        }

        if (null !== $this->upType) {
            $res['UpType'] = $this->upType;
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
        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['InReplyToRcsId'])) {
            $model->inReplyToRcsId = $map['InReplyToRcsId'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['RcsId'])) {
            $model->rcsId = $map['RcsId'];
        }

        if (isset($map['SendTime'])) {
            $model->sendTime = $map['SendTime'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['TemplateCode'])) {
            $model->templateCode = $map['TemplateCode'];
        }

        if (isset($map['UpType'])) {
            $model->upType = $map['UpType'];
        }

        return $model;
    }
}
