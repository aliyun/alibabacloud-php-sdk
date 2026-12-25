<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class RewriteChannelTitleRequest extends Model
{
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
    public $userRequirement;

    /**
     * @var string
     */
    public $websiteId;
    protected $_name = [
        'draftId' => 'DraftId',
        'expectedWebsiteDraftVersion' => 'ExpectedWebsiteDraftVersion',
        'userRequirement' => 'UserRequirement',
        'websiteId' => 'WebsiteId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->draftId) {
            $res['DraftId'] = $this->draftId;
        }

        if (null !== $this->expectedWebsiteDraftVersion) {
            $res['ExpectedWebsiteDraftVersion'] = $this->expectedWebsiteDraftVersion;
        }

        if (null !== $this->userRequirement) {
            $res['UserRequirement'] = $this->userRequirement;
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
        if (isset($map['DraftId'])) {
            $model->draftId = $map['DraftId'];
        }

        if (isset($map['ExpectedWebsiteDraftVersion'])) {
            $model->expectedWebsiteDraftVersion = $map['ExpectedWebsiteDraftVersion'];
        }

        if (isset($map['UserRequirement'])) {
            $model->userRequirement = $map['UserRequirement'];
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        return $model;
    }
}
