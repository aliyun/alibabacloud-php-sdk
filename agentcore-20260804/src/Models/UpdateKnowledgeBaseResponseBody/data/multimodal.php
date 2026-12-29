<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseResponseBody\data\multimodal\audio;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseResponseBody\data\multimodal\image;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseResponseBody\data\multimodal\text;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseResponseBody\data\multimodal\video;

class multimodal extends Model
{
    /**
     * @var string[]
     */
    public $assetTypes;

    /**
     * @var audio
     */
    public $audio;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var image
     */
    public $image;

    /**
     * @var text
     */
    public $text;

    /**
     * @var video
     */
    public $video;
    protected $_name = [
        'assetTypes' => 'assetTypes',
        'audio' => 'audio',
        'enabled' => 'enabled',
        'image' => 'image',
        'text' => 'text',
        'video' => 'video',
    ];

    public function validate()
    {
        if (\is_array($this->assetTypes)) {
            Model::validateArray($this->assetTypes);
        }
        if (null !== $this->audio) {
            $this->audio->validate();
        }
        if (null !== $this->image) {
            $this->image->validate();
        }
        if (null !== $this->text) {
            $this->text->validate();
        }
        if (null !== $this->video) {
            $this->video->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetTypes) {
            if (\is_array($this->assetTypes)) {
                $res['assetTypes'] = [];
                $n1 = 0;
                foreach ($this->assetTypes as $item1) {
                    $res['assetTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->audio) {
            $res['audio'] = null !== $this->audio ? $this->audio->toArray($noStream) : $this->audio;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->image) {
            $res['image'] = null !== $this->image ? $this->image->toArray($noStream) : $this->image;
        }

        if (null !== $this->text) {
            $res['text'] = null !== $this->text ? $this->text->toArray($noStream) : $this->text;
        }

        if (null !== $this->video) {
            $res['video'] = null !== $this->video ? $this->video->toArray($noStream) : $this->video;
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
        if (isset($map['assetTypes'])) {
            if (!empty($map['assetTypes'])) {
                $model->assetTypes = [];
                $n1 = 0;
                foreach ($map['assetTypes'] as $item1) {
                    $model->assetTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['audio'])) {
            $model->audio = audio::fromMap($map['audio']);
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['image'])) {
            $model->image = image::fromMap($map['image']);
        }

        if (isset($map['text'])) {
            $model->text = text::fromMap($map['text']);
        }

        if (isset($map['video'])) {
            $model->video = video::fromMap($map['video']);
        }

        return $model;
    }
}
