import PageMeta from "../../components/common/PageMeta";
import PageBreadcrumb from "../../components/common/PageBreadCrumb";
import ComponentCard from "../../components/common/ComponentCard";
import Badge from "../../components/ui/badge/Badge";
import DataTable from "../../components/tables/DataTable";
import { FaRegEdit } from "react-icons/fa";
import { MdDeleteSweep } from "react-icons/md";
import { useModal } from "../../hooks/useModal";
import { Modal } from "../../components/ui/modal";
import Label from "../../components/form/Label";
import Input from "../../components/form/input/InputField";
import Button from "../../components/ui/button/Button";
import { useState } from "react";
import SearchSelect from "../../components/form/SearchSelect";
export default function Student() {
  const { isOpen, openModal, closeModal } = useModal();

  // Define the table data using the interface
  const tableData = [
    {
      id: 1,
      photo: "/images/user/user-17.jpg",
      name: "Lindsey Curtis",
      name_kh: "​សំ​ លីដា",
      gender: "female",
      phone: "0965231272",
      // team: {
      //   images: [
      //     "/images/user/user-22.jpg",
      //     "/images/user/user-23.jpg",
      //     "/images/user/user-24.jpg",
      //   ],
      // },
      facultity: "IT",
      year: "2",
      semester: "1",
      status: "Active",
    },
    {
      id: 2,
      photo: "/images/user/user-17.jpg",
      name: "Lindsey Curtis",
      name_kh: "​សំ​ លីដា",
      gender: "female",
      phone: "0965231272",
      // team: {
      //   images: [
      //     "/images/user/user-22.jpg",
      //     "/images/user/user-23.jpg",
      //     "/images/user/user-24.jpg",
      //   ],
      // },
      facultity: "IT",
      year: "2",
      semester: "1",
      status: "Active",
    },
  ];

  const columns = [
    {
      label: "id",
      key: "id",
    },
    {
      label: "Student",
      render: (row) => (
        <div className="flex items-center gap-3">
          <img
            src={row.photo}
            alt={row.name}
            className="w-10 h-10 rounded-full"
          />
          <div>
            <div className="font-medium text-gray-800 dark:text-white/90">
              {row.name}
            </div>
            <div className="text-xs text-gray-400">{row.name_kh}</div>
          </div>
        </div>
      ),
    },
    {
      label: "Gender",
      key: "gender",
    },

    {
      label: "Phone",
      key: "phone",
    },
    {
      label: "Facultity",
      key: "facultity",
    },
    {
      label: "Years",
      key: "year",
    },
    {
      label: "Semester",
      key: "semester",
    },
    {
      label: "Status",
      render: (row) => (
        <Badge
          size="sm"
          color={
            row.status === "Active"
              ? "success"
              : row.status === "Pending"
                ? "warning"
                : "error"
          }
        >
          {row.status}
        </Badge>
      ),
    },
    
  ];
  const vendorOptions = [
    { value: "vendor-tax", label: "Vendor Tax" },
    { value: "manufacturer", label: "Manufacturer" },
    { value: "supplier", label: "Supplier" },
    { value: "operational", label: "Operational" },
    { value: "critical", label: "Critical" },
    { value: "strategic", label: "Strategic" },
    { value: "strategic", label: "Strategic" },
    { value: "strategic", label: "Strategic" },
  ];

  return (
    <>
      <PageMeta
        title="Student"
        description="This is React.js Student Dashboard page for TailAdmin - React.js Tailwind CSS Admin Dashboard Template"
      />
      <PageBreadcrumb pageTitle="Student" />
      <div className="space-y-6">
        <ComponentCard
          title="Student List"
          // desc="desc"
          action={
            <button
              onClick={openModal}
              className="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600"
            >
              + Create
            </button>
          }
        >
          <DataTable
            columns={columns}
            data={tableData}
            actions={(row) => (
              <div className="flex items-center justify-center gap-2">
                <button
                  onClick={() => console.log("edit", row.id)}
                  className="h-8 w-8 flex items-center justify-center rounded-md bg-warning-300 text-white hover:bg-warning-400"
                  // title="Edit"
                >
                  <FaRegEdit />
                </button>
                <button
                  onClick={() => console.log("delete", row.id)}
                  className="h-8 w-8 flex items-center justify-center rounded-md bg-red-500 text-white hover:bg-red-600"
                  // title="Delete"
                >
                  <MdDeleteSweep />
                </button>
              </div>
            )}
          />
        </ComponentCard>
      </div>
      {/* modal create */}
      <Modal isOpen={isOpen} onClose={closeModal} className="max-w-[900px] m-4">
        <div className="relative w-full p-4  overflow-y-auto bg-white no-scrollbar rounded-3xl dark:bg-gray-900 lg:p-7 ">
          <div className="px-2 pr-14">
            <h4 className="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
              Create Student
            </h4>
            <p className="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7 ">
              Update your details to keep your profile up-to-date.
            </p>
          </div>
          <form className="flex flex-col ">
            <div className="px-2">
              <div className="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                <div>
                  <Label>code</Label>
                  <Input type="text" placeholder={"enter card id"} />
                </div>
                <div>
                  <Label>name (en)</Label>
                  <Input type="text" placeholder={"enter name english"} />
                </div>
                <div>
                  <Label>name (Kh)</Label>
                  <Input type="text" placeholder={"enter name khmer"} />
                </div>
                <div>
                  <div>
                    <Label>Phone</Label>
                    <Input type="text" placeholder={"enter phone number"} />
                  </div>
                </div>
                <div>
                  <Label>Facultity</Label>
                  <SearchSelect
                    options={vendorOptions}
                    placeholder="Select a vendor type"
                    onChange={(value) => console.log(value)}
                  />
                </div>
                <div>
                  <Label>Year</Label>
                  <SearchSelect
                    options={vendorOptions}
                    placeholder="Select a vendor type"
                    onChange={(value) => console.log(value)}
                  />
                </div>
                <div>
                  <Label>Semester</Label>
                  <SearchSelect
                    options={vendorOptions}
                    placeholder="Select a vendor type"
                    onChange={(value) => console.log(value)}
                  />
                </div>
                
                <div>
                  <Label>Status</Label>
                  <SearchSelect
                    options={vendorOptions}
                    placeholder="Select a vendor type"
                    onChange={(value) => console.log(value)}
                  />
                </div>
              </div>
            </div>
            <div className="flex items-center gap-3 px-2 mt-6 lg:justify-end">
              <Button size="sm" variant="outline" onClick={closeModal}>
                Cancel
              </Button>
              <Button size="sm">Save</Button>
            </div>
          </form>
        </div>
      </Modal>
    </>
  );
}
