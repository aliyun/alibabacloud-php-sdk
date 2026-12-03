<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphResponseBody;

use AlibabaCloud\Dara\Model;

class nodes extends Model
{
    /**
     * @var string
     */
    public $context;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $entities;

    /**
     * @var string
     */
    public $eventDate;

    /**
     * @var string
     */
    public $factType;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $label;

    /**
     * @var string
     */
    public $mentionedAt;

    /**
     * @var string
     */
    public $occurredEnd;

    /**
     * @var string
     */
    public $occurredStart;

    /**
     * @var string[]
     */
    public $tags;

    /**
     * @var string
     */
    public $text;
    protected $_name = [
        'context' => 'context',
        'createdAt' => 'createdAt',
        'entities' => 'entities',
        'eventDate' => 'eventDate',
        'factType' => 'factType',
        'id' => 'id',
        'label' => 'label',
        'mentionedAt' => 'mentionedAt',
        'occurredEnd' => 'occurredEnd',
        'occurredStart' => 'occurredStart',
        'tags' => 'tags',
        'text' => 'text',
    ];

    public function validate()
    {
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->context) {
            $res['context'] = $this->context;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->entities) {
            $res['entities'] = $this->entities;
        }

        if (null !== $this->eventDate) {
            $res['eventDate'] = $this->eventDate;
        }

        if (null !== $this->factType) {
            $res['factType'] = $this->factType;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->label) {
            $res['label'] = $this->label;
        }

        if (null !== $this->mentionedAt) {
            $res['mentionedAt'] = $this->mentionedAt;
        }

        if (null !== $this->occurredEnd) {
            $res['occurredEnd'] = $this->occurredEnd;
        }

        if (null !== $this->occurredStart) {
            $res['occurredStart'] = $this->occurredStart;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->text) {
            $res['text'] = $this->text;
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
        if (isset($map['context'])) {
            $model->context = $map['context'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['entities'])) {
            $model->entities = $map['entities'];
        }

        if (isset($map['eventDate'])) {
            $model->eventDate = $map['eventDate'];
        }

        if (isset($map['factType'])) {
            $model->factType = $map['factType'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['label'])) {
            $model->label = $map['label'];
        }

        if (isset($map['mentionedAt'])) {
            $model->mentionedAt = $map['mentionedAt'];
        }

        if (isset($map['occurredEnd'])) {
            $model->occurredEnd = $map['occurredEnd'];
        }

        if (isset($map['occurredStart'])) {
            $model->occurredStart = $map['occurredStart'];
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['text'])) {
            $model->text = $map['text'];
        }

        return $model;
    }
}
