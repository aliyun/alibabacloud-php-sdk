<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\SyncNotifyTargetFromV1ManuallyResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\MergeContact;
use AlibabaCloud\SDK\Cms\V20240330\Models\MergeContactGroup;
use AlibabaCloud\SDK\Cms\V20240330\Models\MergeOncallSchedule;
use AlibabaCloud\SDK\Cms\V20240330\Models\MergeRobot;
use AlibabaCloud\SDK\Cms\V20240330\Models\MergeWebhook;

class data extends Model
{
    /**
     * @var MergeContactGroup[][]
     */
    public $conflictContactGroups;

    /**
     * @var MergeContact[][]
     */
    public $conflictContacts;

    /**
     * @var MergeOncallSchedule[][]
     */
    public $conflictDuties;

    /**
     * @var MergeRobot[][]
     */
    public $conflictRobots;

    /**
     * @var MergeWebhook[][]
     */
    public $conflictWebhooks;

    /**
     * @var MergeContactGroup[]
     */
    public $mergedContactGroups;

    /**
     * @var MergeContact[]
     */
    public $mergedContacts;

    /**
     * @var MergeOncallSchedule[]
     */
    public $mergedDuties;

    /**
     * @var MergeRobot[]
     */
    public $mergedRobots;

    /**
     * @var MergeWebhook[]
     */
    public $mergedWebhooks;
    protected $_name = [
        'conflictContactGroups' => 'conflictContactGroups',
        'conflictContacts' => 'conflictContacts',
        'conflictDuties' => 'conflictDuties',
        'conflictRobots' => 'conflictRobots',
        'conflictWebhooks' => 'conflictWebhooks',
        'mergedContactGroups' => 'mergedContactGroups',
        'mergedContacts' => 'mergedContacts',
        'mergedDuties' => 'mergedDuties',
        'mergedRobots' => 'mergedRobots',
        'mergedWebhooks' => 'mergedWebhooks',
    ];

    public function validate()
    {
        if (\is_array($this->conflictContactGroups)) {
            Model::validateArray($this->conflictContactGroups);
        }
        if (\is_array($this->conflictContacts)) {
            Model::validateArray($this->conflictContacts);
        }
        if (\is_array($this->conflictDuties)) {
            Model::validateArray($this->conflictDuties);
        }
        if (\is_array($this->conflictRobots)) {
            Model::validateArray($this->conflictRobots);
        }
        if (\is_array($this->conflictWebhooks)) {
            Model::validateArray($this->conflictWebhooks);
        }
        if (\is_array($this->mergedContactGroups)) {
            Model::validateArray($this->mergedContactGroups);
        }
        if (\is_array($this->mergedContacts)) {
            Model::validateArray($this->mergedContacts);
        }
        if (\is_array($this->mergedDuties)) {
            Model::validateArray($this->mergedDuties);
        }
        if (\is_array($this->mergedRobots)) {
            Model::validateArray($this->mergedRobots);
        }
        if (\is_array($this->mergedWebhooks)) {
            Model::validateArray($this->mergedWebhooks);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conflictContactGroups) {
            if (\is_array($this->conflictContactGroups)) {
                $res['conflictContactGroups'] = [];
                foreach ($this->conflictContactGroups as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['conflictContactGroups'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['conflictContactGroups'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->conflictContacts) {
            if (\is_array($this->conflictContacts)) {
                $res['conflictContacts'] = [];
                foreach ($this->conflictContacts as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['conflictContacts'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['conflictContacts'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->conflictDuties) {
            if (\is_array($this->conflictDuties)) {
                $res['conflictDuties'] = [];
                foreach ($this->conflictDuties as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['conflictDuties'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['conflictDuties'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->conflictRobots) {
            if (\is_array($this->conflictRobots)) {
                $res['conflictRobots'] = [];
                foreach ($this->conflictRobots as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['conflictRobots'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['conflictRobots'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->conflictWebhooks) {
            if (\is_array($this->conflictWebhooks)) {
                $res['conflictWebhooks'] = [];
                foreach ($this->conflictWebhooks as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['conflictWebhooks'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['conflictWebhooks'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->mergedContactGroups) {
            if (\is_array($this->mergedContactGroups)) {
                $res['mergedContactGroups'] = [];
                $n1 = 0;
                foreach ($this->mergedContactGroups as $item1) {
                    $res['mergedContactGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mergedContacts) {
            if (\is_array($this->mergedContacts)) {
                $res['mergedContacts'] = [];
                $n1 = 0;
                foreach ($this->mergedContacts as $item1) {
                    $res['mergedContacts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mergedDuties) {
            if (\is_array($this->mergedDuties)) {
                $res['mergedDuties'] = [];
                $n1 = 0;
                foreach ($this->mergedDuties as $item1) {
                    $res['mergedDuties'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mergedRobots) {
            if (\is_array($this->mergedRobots)) {
                $res['mergedRobots'] = [];
                $n1 = 0;
                foreach ($this->mergedRobots as $item1) {
                    $res['mergedRobots'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mergedWebhooks) {
            if (\is_array($this->mergedWebhooks)) {
                $res['mergedWebhooks'] = [];
                $n1 = 0;
                foreach ($this->mergedWebhooks as $item1) {
                    $res['mergedWebhooks'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['conflictContactGroups'])) {
            if (!empty($map['conflictContactGroups'])) {
                $model->conflictContactGroups = [];
                foreach ($map['conflictContactGroups'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->conflictContactGroups[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->conflictContactGroups[$key1][$n2] = MergeContactGroup::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['conflictContacts'])) {
            if (!empty($map['conflictContacts'])) {
                $model->conflictContacts = [];
                foreach ($map['conflictContacts'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->conflictContacts[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->conflictContacts[$key1][$n2] = MergeContact::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['conflictDuties'])) {
            if (!empty($map['conflictDuties'])) {
                $model->conflictDuties = [];
                foreach ($map['conflictDuties'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->conflictDuties[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->conflictDuties[$key1][$n2] = MergeOncallSchedule::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['conflictRobots'])) {
            if (!empty($map['conflictRobots'])) {
                $model->conflictRobots = [];
                foreach ($map['conflictRobots'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->conflictRobots[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->conflictRobots[$key1][$n2] = MergeRobot::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['conflictWebhooks'])) {
            if (!empty($map['conflictWebhooks'])) {
                $model->conflictWebhooks = [];
                foreach ($map['conflictWebhooks'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->conflictWebhooks[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->conflictWebhooks[$key1][$n2] = MergeWebhook::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['mergedContactGroups'])) {
            if (!empty($map['mergedContactGroups'])) {
                $model->mergedContactGroups = [];
                $n1 = 0;
                foreach ($map['mergedContactGroups'] as $item1) {
                    $model->mergedContactGroups[$n1] = MergeContactGroup::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['mergedContacts'])) {
            if (!empty($map['mergedContacts'])) {
                $model->mergedContacts = [];
                $n1 = 0;
                foreach ($map['mergedContacts'] as $item1) {
                    $model->mergedContacts[$n1] = MergeContact::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['mergedDuties'])) {
            if (!empty($map['mergedDuties'])) {
                $model->mergedDuties = [];
                $n1 = 0;
                foreach ($map['mergedDuties'] as $item1) {
                    $model->mergedDuties[$n1] = MergeOncallSchedule::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['mergedRobots'])) {
            if (!empty($map['mergedRobots'])) {
                $model->mergedRobots = [];
                $n1 = 0;
                foreach ($map['mergedRobots'] as $item1) {
                    $model->mergedRobots[$n1] = MergeRobot::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['mergedWebhooks'])) {
            if (!empty($map['mergedWebhooks'])) {
                $model->mergedWebhooks = [];
                $n1 = 0;
                foreach ($map['mergedWebhooks'] as $item1) {
                    $model->mergedWebhooks[$n1] = MergeWebhook::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
