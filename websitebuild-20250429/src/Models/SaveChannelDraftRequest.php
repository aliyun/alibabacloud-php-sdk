<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveChannelDraftRequest\coverImages;

class SaveChannelDraftRequest extends Model
{
    /**
     * @var string
     */
    public $adaptedContent;

    /**
     * @var string
     */
    public $adaptedTitle;

    /**
     * @var string
     */
    public $channelAccountName;

    /**
     * @var bool
     */
    public $clearCoverImages;

    /**
     * @var coverImages[]
     */
    public $coverImages;

    /**
     * @var string
     */
    public $draftId;

    /**
     * @var int
     */
    public $expectedWebsiteDraftVersion;

    /**
     * @var string
     */
    public $websiteId;

    /**
     * @var string
     */
    public $websiteNavName;
    protected $_name = [
        'adaptedContent' => 'AdaptedContent',
        'adaptedTitle' => 'AdaptedTitle',
        'channelAccountName' => 'ChannelAccountName',
        'clearCoverImages' => 'ClearCoverImages',
        'coverImages' => 'CoverImages',
        'draftId' => 'DraftId',
        'expectedWebsiteDraftVersion' => 'ExpectedWebsiteDraftVersion',
        'websiteId' => 'WebsiteId',
        'websiteNavName' => 'WebsiteNavName',
    ];

    public function validate()
    {
        if (\is_array($this->coverImages)) {
            Model::validateArray($this->coverImages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adaptedContent) {
            $res['AdaptedContent'] = $this->adaptedContent;
        }

        if (null !== $this->adaptedTitle) {
            $res['AdaptedTitle'] = $this->adaptedTitle;
        }

        if (null !== $this->channelAccountName) {
            $res['ChannelAccountName'] = $this->channelAccountName;
        }

        if (null !== $this->clearCoverImages) {
            $res['ClearCoverImages'] = $this->clearCoverImages;
        }

        if (null !== $this->coverImages) {
            if (\is_array($this->coverImages)) {
                $res['CoverImages'] = [];
                $n1 = 0;
                foreach ($this->coverImages as $item1) {
                    $res['CoverImages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->draftId) {
            $res['DraftId'] = $this->draftId;
        }

        if (null !== $this->expectedWebsiteDraftVersion) {
            $res['ExpectedWebsiteDraftVersion'] = $this->expectedWebsiteDraftVersion;
        }

        if (null !== $this->websiteId) {
            $res['WebsiteId'] = $this->websiteId;
        }

        if (null !== $this->websiteNavName) {
            $res['WebsiteNavName'] = $this->websiteNavName;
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
        if (isset($map['AdaptedContent'])) {
            $model->adaptedContent = $map['AdaptedContent'];
        }

        if (isset($map['AdaptedTitle'])) {
            $model->adaptedTitle = $map['AdaptedTitle'];
        }

        if (isset($map['ChannelAccountName'])) {
            $model->channelAccountName = $map['ChannelAccountName'];
        }

        if (isset($map['ClearCoverImages'])) {
            $model->clearCoverImages = $map['ClearCoverImages'];
        }

        if (isset($map['CoverImages'])) {
            if (!empty($map['CoverImages'])) {
                $model->coverImages = [];
                $n1 = 0;
                foreach ($map['CoverImages'] as $item1) {
                    $model->coverImages[$n1] = coverImages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DraftId'])) {
            $model->draftId = $map['DraftId'];
        }

        if (isset($map['ExpectedWebsiteDraftVersion'])) {
            $model->expectedWebsiteDraftVersion = $map['ExpectedWebsiteDraftVersion'];
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        if (isset($map['WebsiteNavName'])) {
            $model->websiteNavName = $map['WebsiteNavName'];
        }

        return $model;
    }
}
