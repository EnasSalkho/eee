<?php

namespace App\Modules\Course\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Modules\Course\Http\Requests\AdminStoreCourseRequest;
use App\Modules\Course\Http\Requests\AdminUpdateCourseRequest;
use App\Modules\Course\DTOs\CourseData;
use App\Modules\Course\Services\CourseServices;
/**
 * Class CourseCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CourseCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
      CRUD::setModel(\App\Modules\Course\Model\Course::class);
      CRUD::setRoute(config('backpack.base.route_prefix') . '/course');
      CRUD::setEntityNameStrings('course', 'courses');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
      CRUD::setValidation(AdminStoreCourseRequest::class);
      CRUD::column(['name'=>'title']);
      CRUD::addColumn([
        'name'=>'description',
        'type'=>'textarea'
      ]);
      CRUD::addColumn([
        'name'=>'requirements',
        'type'=>'textarea'
      ]);
      CRUD::addColumn([
        'name'=>'outcomes',
        'type'=>'textarea'
      ]);
      CRUD::column([
        'name'=>'type',
        'type'=>'string'
      ]);
      CRUD::addColumn([
        'name' => 'instructor_id',
        'type' => 'select',
        'entity' => 'instructor',
        'model' => "App\Modules\User\Models\User",
        'attribute' => 'name',
        'label' => 'Instructor',
      ]);
      CRUD::addColumn([
        'name'=>'status',
        'type'=>'string'
      ]);
      CRUD::addColumn([
        'name'=>'start_date',
        'type'=>'date'
      ]);
      CRUD::addColumn([
        'name'=>'end_date',
        'type'=>'date'
      ]);
      CRUD::addColumn([
        'name'=>'hours',
        'type'=>'number'
      ]);
      CRUD::addColumn([
        'name'=>'is_archived',
        'type'=>'boolean'
      ]);
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
      CRUD::setValidation(AdminStoreCourseRequest::class);
      CRUD::field('title');
      CRUD::addField([
        'name'=>'description',
        'type'=>'textarea'
      ]);
      CRUD::addField([
        'name'=>'requirements',
        'type'=>'textarea'
      ]);
      CRUD::addField([
        'name'=>'outcomes',
        'type'=>'textarea'
      ]);
      CRUD::addField([
        'name'=>'type',
        'type'=>'select_from_array',
        'options'=>[
          'online'=>'Online',
          'offline'=>'Offline',
          'hybrid'=>'Hybrid'
        ]
      ]);
      CRUD::addField([
        'name' => 'instructor_id',
        'type' => 'select',
        'entity' => 'instructor',
        'model' => "App\Modules\User\Models\User",
        'attribute' => 'name',
        'label' => 'Instructor',
        'options' => function ($query) {
          return $query->role('coach')->get();
        },
      ]);
      CRUD::addField([
        'name'=>'status',
        'type'=>'select_from_array',
        'options'=>[
          'active'=>'Active',
          'pending'=>'Pending',
          'completed'=>'Completed',
          'cancelled'=>'Cancelled',
        ]
      ]);
      CRUD::addField([
        'name'=>'start_date',
        'type'=>'date'
      ]);
      CRUD::addField([
        'name'=>'end_date',
        'type'=>'date'
      ]);
      CRUD::addField([
        'name'=>'hours',
        'type'=>'number'
      ]);
      CRUD::addField([
        'name'=>'is_archived',
        'type'=>'boolean'
      ]);
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
      $this->crud->validateRequest(AdminUpdateCourseRequest::class);
      $this->setupCreateOperation();
    }

    public function store()
    {
      $request = $this->crud->validateRequest();
      $dto = CourseData::fromRequest($request);
      app(CourseServices::class)->createCourse($dto,'active');
      return redirect()->back();
    }

    public function update()
    {
      $request = $this->crud->validateRequest();
      $dto = CourseData::fromRequest($request);
      $course = $this->crud->getCurrentEntry();
      app(CourseServices::class)->updateCourse($course, $dto);
      return redirect()->back();
    }
}
