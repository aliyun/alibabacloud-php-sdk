<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class GetPodPagedLogsRequest extends Model
{
    /**
     * @var string
     */
    public $containers;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var bool
     */
    public $ignoreTruncate;

    /**
     * @var string
     */
    public $keyWords;

    /**
     * @var int
     */
    public $maxLines;

    /**
     * @var int
     */
    public $offset;

    /**
     * @var string
     */
    public $podUids;

    /**
     * @var bool
     */
    public $reverse;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var string
     */
    public $token;
    protected $_name = [
        'containers' => 'Containers',
        'endTime' => 'EndTime',
        'ignoreTruncate' => 'IgnoreTruncate',
        'keyWords' => 'KeyWords',
        'maxLines' => 'MaxLines',
        'offset' => 'Offset',
        'podUids' => 'PodUids',
        'reverse' => 'Reverse',
        'source' => 'Source',
        'startTime' => 'StartTime',
        'token' => 'Token',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->containers) {
            $res['Containers'] = $this->containers;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->ignoreTruncate) {
            $res['IgnoreTruncate'] = $this->ignoreTruncate;
        }

        if (null !== $this->keyWords) {
            $res['KeyWords'] = $this->keyWords;
        }

        if (null !== $this->maxLines) {
            $res['MaxLines'] = $this->maxLines;
        }

        if (null !== $this->offset) {
            $res['Offset'] = $this->offset;
        }

        if (null !== $this->podUids) {
            $res['PodUids'] = $this->podUids;
        }

        if (null !== $this->reverse) {
            $res['Reverse'] = $this->reverse;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->token) {
            $res['Token'] = $this->token;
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
        if (isset($map['Containers'])) {
            $model->containers = $map['Containers'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['IgnoreTruncate'])) {
            $model->ignoreTruncate = $map['IgnoreTruncate'];
        }

        if (isset($map['KeyWords'])) {
            $model->keyWords = $map['KeyWords'];
        }

        if (isset($map['MaxLines'])) {
            $model->maxLines = $map['MaxLines'];
        }

        if (isset($map['Offset'])) {
            $model->offset = $map['Offset'];
        }

        if (isset($map['PodUids'])) {
            $model->podUids = $map['PodUids'];
        }

        if (isset($map['Reverse'])) {
            $model->reverse = $map['Reverse'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['Token'])) {
            $model->token = $map['Token'];
        }

        return $model;
    }
}
