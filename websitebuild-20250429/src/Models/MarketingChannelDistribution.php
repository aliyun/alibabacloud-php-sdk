<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class MarketingChannelDistribution extends Model
{
    /**
     * @var int
     */
    public $articleCount;

    /**
     * @var string
     */
    public $channel;
    protected $_name = [
        'articleCount' => 'ArticleCount',
        'channel' => 'Channel',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleCount) {
            $res['ArticleCount'] = $this->articleCount;
        }

        if (null !== $this->channel) {
            $res['Channel'] = $this->channel;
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
        if (isset($map['ArticleCount'])) {
            $model->articleCount = $map['ArticleCount'];
        }

        if (isset($map['Channel'])) {
            $model->channel = $map['Channel'];
        }

        return $model;
    }
}
