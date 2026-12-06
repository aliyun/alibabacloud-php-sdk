<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeBase extends Model
{
    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $knowledgeBaseId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $officialSiteUrl;

    /**
     * @var BrandKnowledgeProfile
     */
    public $profile;

    /**
     * @var BrandKnowledgeQuestion[]
     */
    public $questions;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $updatedAt;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'createdAt' => 'CreatedAt',
        'description' => 'Description',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'name' => 'Name',
        'officialSiteUrl' => 'OfficialSiteUrl',
        'profile' => 'Profile',
        'questions' => 'Questions',
        'status' => 'Status',
        'updatedAt' => 'UpdatedAt',
        'version' => 'Version',
    ];

    public function validate()
    {
        if (null !== $this->profile) {
            $this->profile->validate();
        }
        if (\is_array($this->questions)) {
            Model::validateArray($this->questions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->officialSiteUrl) {
            $res['OfficialSiteUrl'] = $this->officialSiteUrl;
        }

        if (null !== $this->profile) {
            $res['Profile'] = null !== $this->profile ? $this->profile->toArray($noStream) : $this->profile;
        }

        if (null !== $this->questions) {
            if (\is_array($this->questions)) {
                $res['Questions'] = [];
                $n1 = 0;
                foreach ($this->questions as $item1) {
                    $res['Questions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->updatedAt) {
            $res['UpdatedAt'] = $this->updatedAt;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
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
        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OfficialSiteUrl'])) {
            $model->officialSiteUrl = $map['OfficialSiteUrl'];
        }

        if (isset($map['Profile'])) {
            $model->profile = BrandKnowledgeProfile::fromMap($map['Profile']);
        }

        if (isset($map['Questions'])) {
            if (!empty($map['Questions'])) {
                $model->questions = [];
                $n1 = 0;
                foreach ($map['Questions'] as $item1) {
                    $model->questions[$n1] = BrandKnowledgeQuestion::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UpdatedAt'])) {
            $model->updatedAt = $map['UpdatedAt'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        return $model;
    }
}
