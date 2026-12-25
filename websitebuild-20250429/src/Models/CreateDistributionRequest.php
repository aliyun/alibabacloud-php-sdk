<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class CreateDistributionRequest extends Model
{
    /**
     * @var string
     */
    public $articleId;

    /**
     * @var string[]
     */
    public $channels;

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
        'channels' => 'Channels',
        'clientToken' => 'ClientToken',
        'expectedWebsiteDraftVersion' => 'ExpectedWebsiteDraftVersion',
        'takeOverWebsite' => 'TakeOverWebsite',
        'websiteId' => 'WebsiteId',
    ];

    public function validate()
    {
        if (\is_array($this->channels)) {
            Model::validateArray($this->channels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleId) {
            $res['ArticleId'] = $this->articleId;
        }

        if (null !== $this->channels) {
            if (\is_array($this->channels)) {
                $res['Channels'] = [];
                $n1 = 0;
                foreach ($this->channels as $item1) {
                    $res['Channels'][$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['Channels'])) {
                $model->channels = [];
                $n1 = 0;
                foreach ($map['Channels'] as $item1) {
                    $model->channels[$n1] = $item1;
                    ++$n1;
                }
            }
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
