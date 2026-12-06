<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class MarketingGenerationDay extends Model
{
    /**
     * @var int
     */
    public $articleTasks;

    /**
     * @var string
     */
    public $date;

    /**
     * @var int
     */
    public $imageTasks;

    /**
     * @var int
     */
    public $videoTasks;
    protected $_name = [
        'articleTasks' => 'ArticleTasks',
        'date' => 'Date',
        'imageTasks' => 'ImageTasks',
        'videoTasks' => 'VideoTasks',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->articleTasks) {
            $res['ArticleTasks'] = $this->articleTasks;
        }

        if (null !== $this->date) {
            $res['Date'] = $this->date;
        }

        if (null !== $this->imageTasks) {
            $res['ImageTasks'] = $this->imageTasks;
        }

        if (null !== $this->videoTasks) {
            $res['VideoTasks'] = $this->videoTasks;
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
        if (isset($map['ArticleTasks'])) {
            $model->articleTasks = $map['ArticleTasks'];
        }

        if (isset($map['Date'])) {
            $model->date = $map['Date'];
        }

        if (isset($map['ImageTasks'])) {
            $model->imageTasks = $map['ImageTasks'];
        }

        if (isset($map['VideoTasks'])) {
            $model->videoTasks = $map['VideoTasks'];
        }

        return $model;
    }
}
