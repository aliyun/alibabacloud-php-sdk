<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body\multimodal\audio;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body\multimodal\image;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body\multimodal\text;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body\multimodal\video;

class multimodal extends Model
{
    /**
     * @var audio
     */
    public $audio;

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
        'audio' => 'audio',
        'image' => 'image',
        'text' => 'text',
        'video' => 'video',
    ];

    public function validate()
    {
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
        if (null !== $this->audio) {
            $res['audio'] = null !== $this->audio ? $this->audio->toArray($noStream) : $this->audio;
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
        if (isset($map['audio'])) {
            $model->audio = audio::fromMap($map['audio']);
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
