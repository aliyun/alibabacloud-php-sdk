<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class ListAgentUsageConversationsRequest extends Model
{
    /**
     * @var string
     */
    public $channelIds;

    /**
     * @var string
     */
    public $cursor;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $modelIds;

    /**
     * @var string
     */
    public $month;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var string
     */
    public $sources;

    /**
     * @var string
     */
    public $usageTypes;
    protected $_name = [
        'channelIds' => 'ChannelIds',
        'cursor' => 'Cursor',
        'limit' => 'Limit',
        'modelIds' => 'ModelIds',
        'month' => 'Month',
        'pageNumber' => 'PageNumber',
        'sources' => 'Sources',
        'usageTypes' => 'UsageTypes',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->channelIds) {
            $res['ChannelIds'] = $this->channelIds;
        }

        if (null !== $this->cursor) {
            $res['Cursor'] = $this->cursor;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->modelIds) {
            $res['ModelIds'] = $this->modelIds;
        }

        if (null !== $this->month) {
            $res['Month'] = $this->month;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->sources) {
            $res['Sources'] = $this->sources;
        }

        if (null !== $this->usageTypes) {
            $res['UsageTypes'] = $this->usageTypes;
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
        if (isset($map['ChannelIds'])) {
            $model->channelIds = $map['ChannelIds'];
        }

        if (isset($map['Cursor'])) {
            $model->cursor = $map['Cursor'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['ModelIds'])) {
            $model->modelIds = $map['ModelIds'];
        }

        if (isset($map['Month'])) {
            $model->month = $map['Month'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['Sources'])) {
            $model->sources = $map['Sources'];
        }

        if (isset($map['UsageTypes'])) {
            $model->usageTypes = $map['UsageTypes'];
        }

        return $model;
    }
}
