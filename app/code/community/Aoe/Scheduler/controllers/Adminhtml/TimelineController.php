<?php

/**
 * Timeline controller
 *
 * @author Fabrizio Branca
 */
class Aoe_Scheduler_Adminhtml_TimelineController extends Aoe_Scheduler_Controller_AbstractController
{
    public const ADMIN_RESOURCE = 'system/aoe_scheduler/aoe_scheduler_timeline';

    /**
     * Index action
     *
     * @return void
     */
    public function indexAction()
    {
        $this->_initAction()
            ->_addBreadcrumb($this->__('Timeline View'), $this->__('Timeline View'))
            ->_title($this->__('Timeline View'))
            ->renderLayout();
    }
}
