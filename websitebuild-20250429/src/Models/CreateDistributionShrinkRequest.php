<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class CreateDistributionShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $articleId;

    /**
     * @var string
     */
    public $channelsShrink;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $expectedWebsiteDraftVersion;

    /**
     * @var bool
     */
    public $takeOverWebsite;

    /**
     * @var string
     */
    public $websiteId;
    protected $_name = [
        'articleId' => 'ArticleId',
        'channelsShrink' => 'Channels',
        'clientToken' => 'ClientToken',
        'expectedWebsiteDraftVersion' => 'ExpectedWebsiteDraftVersion',
        'takeOverWebsite' => 'TakeOverWebsite',
        'websiteId' => 'WebsiteId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleId) {
            $res['ArticleId'] = $this->articleId;
        }

        if (null !== $this->channelsShrink) {
            $res['Channels'] = $this->channelsShrink;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->expectedWebsiteDraftVersion) {
            $res['ExpectedWebsiteDraftVersion'] = $this->expectedWebsiteDraftVersion;
        }

        if (null !== $this->takeOverWebsite) {
            $res['TakeOverWebsite'] = $this->takeOverWebsite;
        }

        if (null !== $this->websiteId) {
            $res['WebsiteId'] = $this->websiteId;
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
        if (isset($map['ArticleId'])) {
            $model->articleId = $map['ArticleId'];
        }

        if (isset($map['Channels'])) {
            $model->channelsShrink = $map['Channels'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ExpectedWebsiteDraftVersion'])) {
            $model->expectedWebsiteDraftVersion = $map['ExpectedWebsiteDraftVersion'];
        }

        if (isset($map['TakeOverWebsite'])) {
            $model->takeOverWebsite = $map['TakeOverWebsite'];
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        return $model;
    }
}
