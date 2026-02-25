<?php
namespace App\Helpers;

class AcademicStructureHelper
{
  static $html = '';
  static $array = [];

  public static function get_structure_hierarchy(array $structures, array $branch, $parentId=0, $grandParentId=0) 
  {
    try{
        if (empty($branch)) {
            $branch = array();
            foreach ($structures as $structure) {
                $branch[$structure["parent_academic_struct_id"]][$structure["academic_struct_id"]] = $structure;
            }
        }
        if (isset($branch[$parentId])) {
          AcademicStructureHelper::$html .= '<div class="accordion">';
            foreach ($branch[$parentId] as $keyBranch => $itemBranch) {
              $struct_name = '';
              $account_level = 'Account';
              if($itemBranch['parent_academic_struct_id']) {
                $struct_name = '<br>'.$itemBranch['struct_name'];
              }
              if($itemBranch['parent_academic_struct_id']) {
                $account_level = 'Sub Account';
              }

              $type_label = '';
              if(isset($itemBranch['type_name']) && !empty($itemBranch['type_name'])) {
                $type_label = '<div class="badge bg-label-info text-info me-1 fs-tiny mb-1">' . $itemBranch['type_name'] . '</div>';
              }

              AcademicStructureHelper::$html .= '<div class="card accordion-item border">
                                                    <div class="accordion-header d-flex align-items-center flex-grow-1 text-truncate">
                                                      <div 
                                                          type="button" 
                                                          class="accordion-button px-2 collapsed flex-grow-1 text-truncate ms-3"
                                                          data-bs-toggle="collapse" 
                                                          data-bs-target="#collapse'.$itemBranch['academic_struct_id'].'" aria-expanded="true">

                                                          <div>
                                                            ' . $type_label . '
                                                            <br>
                                                            '.$itemBranch['name'].' ('.$itemBranch['total_sub_account'].')
                                                            <span class="text-muted">'.$struct_name.'</span>
                                                         </div>
                                                      </div>';
            if (permissionCheck(['academic_structure_create', 'All Permission'])) {
              AcademicStructureHelper::$html .= '     <button type="button"
                                                        class="btn btn-label-primary btn-sm me-1 form-open d-inline-flex px-4"
                                                        data-action="'.route('academic_structure.create').'"
                                                        data-structure="'.$itemBranch['academic_struct_id'].'"
                                                        data-parent-structure="'.$itemBranch['parent_academic_struct_id'].'"
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top"
                                                        data-type="add" 
                                                        data-bs-original-title="'.__('adminstaticword.New').' Sub Account"
                                                        data-title="'.__('adminstaticword.New').' Sub Account">
                                                        <i class="ti ti-plus"></i>
                                                      </button>';
            }
              AcademicStructureHelper::$html .= '     <div class="d-inline-block me-3">
                                                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                                                        <div class="dropdown-menu dropdown-menu-end m-0">';
                                                        if(permissionCheck(['academic_structure_update','All Permission']))
                                                        {
                                                          AcademicStructureHelper::$html .= '<a href="javascript:void(0);" 
                                                            class="form-open dropdown-item"
                                                            data-type="edit" 
                                                            data-action="'.route('academic_structure.update',$itemBranch['academic_struct_id']).'"
                                                            data-structure="'.$itemBranch['academic_struct_id'].'"
                                                            data-parent-structure="'.$itemBranch['parent_academic_struct_id'].'"
                                                            data-title="'.__('adminstaticword.Edit').' '.$account_level.'">
                                                            Edit
                                                          </a>
                                                          <div class="dropdown-divider"></div>';
                                                        }
                                                        if(permissionCheck(['academic_structure_delete','All Permission'])) {
                                                          AcademicStructureHelper::$html .= '<form class="form-delete submit-no-disable" id="form_delete_'.$itemBranch['academic_struct_id'].'" data-title="'.$itemBranch['name'].'" data-structure="'.$itemBranch['academic_struct_id'].'" data-parent-structure="'.$itemBranch['parent_academic_struct_id'].'" data-grand-parent-structure="'.$grandParentId.'" action="'.route('academic_structure.delete',$itemBranch['academic_struct_id']).'" method="post">
                                                            '.csrf_field().'
                                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                          </form>';
                                                        }
                                                       AcademicStructureHelper::$html .= ' </div>
                                                      </div>';
              AcademicStructureHelper::$html .= '   </div>
                                                    <div id="collapse'.$itemBranch['academic_struct_id'].'" class="accordion-collapse collapse">
                                                    <div class="accordion-body" id="account_structure'.$itemBranch['academic_struct_id'].'">';
              AcademicStructureHelper::get_structure_hierarchy($structures, $branch, $itemBranch["academic_struct_id"], $itemBranch["parent_academic_struct_id"]);
              AcademicStructureHelper::$html .= '</div></div></div>';
            }
            AcademicStructureHelper::$html .= '</div>';  
        }
        return AcademicStructureHelper::$html;
    }catch(\Exception $e){

    }
  }
    
}
