

BEGIN

DECLARE sal_m_ int(5);

DECLARE sal_y_ int(5);

DECLARE  employment_id_ varchar(50);

DECLARE PTAX_ decimal(10,2) DEFAULT 0;

DECLARE financila_year_  int(11);

DECLARE gross_income decimal(10,2) DEFAULT 0;

DECLARE gross_dedudction decimal(10,2) DEFAULT 0;

DECLARE net_pension decimal(10,2) DEFAULT 0;

DECLARE pension_type_  varchar(50);

DECLARE exit_loop BOOLEAN DEFAULT FALSE;

DECLARE pen_pro CURSOR FOR

SELECT

a.`sal_m`,

a.`sal_y`,

a.`employment_id`

FROM

    `payroll_employee_pension_arrears_log` as a

LEFT JOIN payroll_pensioner_pension_month  as b on a.employment_id = b.employment_id and b.sal_m = a.sal_m and b.sal_y = a.sal_y

WHERE

    a.`status` != 'freezed';

DECLARE CONTINUE HANDLER FOR NOT FOUND SET exit_loop = TRUE;

OPEN pen_pro;

    emp_loop: LOOP

        FETCH FROM pen_pro INTO sal_m_,sal_y_,employment_id_;

        IF exit_loop THEN

            LEAVE emp_loop;

        END IF;

DELETE FROM `payroll_pensioner_pension_details` WHERE `sal_m` = sal_m_ and `sal_y` =sal_y_ and `employment_id` = employment_id_; 

DELETE FROM `payroll_pensioner_pension_month` WHERE `sal_m` = sal_m_ and `sal_y` =sal_y_ and `employment_id` = employment_id_;


SELECT fym.financial_year_code INTO financila_year_ FROM fas_financial_year_master AS fym where CONCAT(sal_y_, '-',sal_m_, '-01') BETWEEN fym.from_date AND fym.to_date;


SELECT IF(MAX(ed.id),MAX(ed.id),(SELECT IF(max(ed__.id),MAX(ed__.id),0) FROM payroll_pension_employee_details AS ed__ WHERE ed__.employment_id = employment_id_ AND CONCAT(2019, '-',11, '-01') >= ed__.`effective_from` AND CONCAT(sal_y_, '-',sal_m_, '-01') <= ed__.`end_at`)) INTO @ped FROM payroll_pension_employee_details AS ed WHERE employment_id = employment_id_ AND CONCAT(sal_y_, '-',sal_m_, '-01') >= ed.`effective_from` AND ed.`end_at` is null;

SELECT pension_type_status into @penstion_type from payroll_pension_employee_details where employment_id = employment_id_ and id=@ped;

CASE @penstion_type

WHEN 'NFP' THEN

set @pension_type_value = 2;

ELSE

set @pension_type_value = 1;

END CASE;

IF @penstion_type = 'NP' THEN

   drop table if exists wff ;

    create temporary table if not exists wff 

    as

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

     'ADDITIONAL_PENSION' AS sal_instru_cod,

    1 AS flag_earn_deduction,

    emp_d.additional_amount AS amount

    FROM

    payroll_pension_employee_additional AS emp_d

    WHERE

    emp_d.employment_id = employment_id_

    AND CONCAT(sal_y_, '-',sal_m_, '-01') BETWEEN emp_d.effective_date AND    emp_d.end_at; 

ELSE  

   drop table if exists wff ;

    create temporary table if not exists wff 

    as

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

     'w.f.f' AS sal_instru_cod,

    1 AS flag_earn_deduction,

    emp_d.additional_amount AS amount

    FROM

    payroll_pension_employee_additional AS emp_d

    WHERE

    emp_d.employment_id = ''

    AND CONCAT(sal_m_, '-',sal_y_, '-01') BETWEEN emp_d.effective_date AND    emp_d.end_at; 

END IF;


    drop table if exists arrears ;

    create temporary table if not exists arrears 

    as

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

     'Arrears_' AS sal_instru_cod,

    1 AS flag_earn_deduction,

    COALESCE(sum(emp_d.amount),0) AS amount

    FROM

    payroll_pension_arrears_installment AS emp_d

    WHERE

    emp_d.employment_id = employment_id_

    AND CONCAT(sal_y_, '-',sal_m_, '-01') BETWEEN emp_d.effective_from AND  emp_d.end_at AND emp_d.status = 'f'; 


  drop table if exists ctc1 ;

    create temporary table if not exists ctc1 

    as

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

    'DA_' as sal_instru_cod,

    1 as flag_earn_deduction,

    emp_d.provision_pension_da/@pension_type_value as amount

    FROM payroll_pension_employee_details as emp_d where id=@ped

    UNION

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

    'MEDICAL_' as sal_instru_cod,

    1 as flag_earn_deduction,

    emp_d.MEDICAL_relief as amount

    FROM payroll_pension_employee_details as emp_d where id=@ped

    UNION 

    select

   sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

    'BASIC_' as sal_instru_cod,

    1 as flag_earn_deduction,

    emp_d.provision_pension_basic/@pension_type_value as amount

    FROM payroll_pension_employee_details as emp_d where id=@ped


    UNION

    SELECT * FROM wff

      UNION

    SELECT * FROM arrears where amount != 0

    UNION  

    select

   sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

    'COMMUTED_VALUE_' as sal_instru_cod,

     2 as flag_earn_deduction,

     emp_d.commutation_month_value/@pension_type_value as amount

    FROM payroll_pension_employee_details as emp_d where  id=@ped;



select COALESCE(sum(tem.amount),0) INTO gross_income from  ctc1 as tem WHERE tem.`sal_m` = sal_m_ AND tem.`sal_y` = sal_y_ AND tem.`employment_id` = employment_id_ AND tem.flag_earn_deduction = 1;

select COALESCE(sum(tem.amount),0) INTO gross_dedudction from  ctc1 as tem WHERE tem.`sal_m` = sal_m_ AND tem.`sal_y` = sal_y_ AND tem.`employment_id` = employment_id_ AND tem.flag_earn_deduction = 2;

SELECT gross_income - gross_dedudction INTO gross_income;

SELECT COALESCE(sum(a.monthly_ptax),0)  INTO PTAX_ FROM payroll_employees as b LEFT JOIN t_mst_states as c on c.t_mst_state_id = b.permanent_state LEFT JOIN `payroll_PTAX_slab_master` as a on a.state_code = c.state_code WHERE a.`gross_income_from` <= gross_income and a.`gross_income_to` >=gross_income AND a.state_code = 'BR' AND a.is_active='y' AND b.employment_id =employment_id_ LIMIT 1;

  drop table if exists ctc2 ;

    create temporary table if not exists ctc2 

    as

    select

    sal_m_ as sal_m,

    sal_y_ as sal_y,

    emp_d.employment_id,

    financila_year_ as financial_year_code,

    'PTAX_' as sal_instru_cod,

    2 as flag_earn_deduction,

    PTAX_ as amount

    FROM payroll_pension_employee_details as emp_d where id=@ped;


    drop table if exists fin_pen_details;

    create temporary table if not exists fin_pen_details 

    as

    select

    * from ctc1

    union select * from ctc2

    order by employment_id,FIELD(flag_earn_deduction,1,2,0);


   INSERT INTO payroll_pensioner_pension_details(sal_m,sal_y,employment_id,financial_year_code,sal_instru_code,flag_earn_deduction,amount) SELECT * FROM fin_pen_details;


select COALESCE(sum(tem.amount),0) INTO gross_income from  payroll_pensioner_pension_details as tem WHERE tem.`sal_m` = sal_m_ AND tem.`sal_y` = sal_y_ AND tem.`employment_id` = employment_id_ AND tem.flag_earn_deduction = 1;

select COALESCE(sum(tem.amount),0) INTO gross_dedudction from  payroll_pensioner_pension_details as tem WHERE tem.`sal_m` = sal_m_ AND tem.`sal_y` = sal_y_ AND tem.`employment_id` = employment_id_ AND tem.flag_earn_deduction = 2;

SELECT gross_income-gross_dedudction INTO net_pension;

drop table if exists dump_pm ;

    create temporary table if not exists dump_pm 

    as

SELECT employment_id_ as employment_id,sal_m_ as sal_m,sal_y_ as sal_y,financila_year_ as financial_year_code,MAX(IF(a.sal_instru_code='BASIC_',a.amount,NULL)) AS basic,MAX(IF(a.sal_instru_code='DA_',a.amount,NULL)) AS da,MAX(IF(a.sal_instru_code='MEDICAL_',a.amount,NULL)) AS medical,gross_income as gross_earnings,gross_dedudction as gross_deduction,net_pension as net_pension FROM payroll_pensioner_pension_details as a WHERE a.`sal_m` = sal_m_ AND a.`sal_y` = sal_y_ AND a.`employment_id` = employment_id_;


INSERT INTO  payroll_pensioner_pension_month(sal_m,sal_y,employment_id,financial_year_code,gross_earnings,gross_deduction,net_pension,base_pay,band_pay,bank_account,department_code,designation_code,remarks_date,arrears_process) 

select dump_pm.sal_m,dump_pm.sal_y,dump_pm.employment_id,dump_pm.financial_year_code,dump_pm.gross_earnings,dump_pm.gross_deduction,dump_pm.net_pension,dump_pm.basic,dump_pm.basic,emp_bank.bank_account,emp_dep.department_code,emp_desi.designation_code,CURDATE(),'y' FROM dump_pm

LEFT JOIN payroll_employee_bank as emp_bank on emp_bank.employment_id = dump_pm.employment_id and emp_bank.is_active = 'y' LEFT JOIN payroll_employee_designation as emp_desi ON emp_desi.employment_id = dump_pm.employment_id and emp_desi.is_active = 'y' and emp_desi.end_at is NULL LEFT JOIN payroll_employee_department as emp_dep on emp_dep.employment_id = dump_pm.employment_id and emp_dep.is_active = 'y' and emp_dep.end_at is null LIMIT 1;

END LOOP emp_loop;

CLOSE pen_pro;

TRUNCATE TABLE 	payroll_employee_pension_arrears_log;

END